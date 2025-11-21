<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryComponent extends Component
{
    use withPagination;

    public string $slug = '';
    #[Url]
    public string $sortBy = 'default';
    public array $sortList = [
        'default' => ['title' => 'Default', 'order_field' => 'id', 'order_type' => 'asc'],
        'name_ask' => ['title' => 'Name (a-z)', 'order_field' => 'title', 'order_type' => 'asc'],
        'name_desk' => ['title' => 'Name (z-a)', 'order_field' => 'title', 'order_type' => 'desc'],
        'price_low' => ['title' => 'Price (low > high)', 'order_field' => 'price', 'order_type' => 'asc'],
        'price_high' => ['title' => 'Price (high > low )', 'order_field' => 'price', 'order_type' => 'desc'],
    ];

    #[Url]
    public int $limitBy = 3;
    public array $limitList = [3, 6, 9, 12];
    #[Url]
    public array $selected_filters = [];

    #[Url]
    public $min_price;
    #[Url]
    public $max_price;

    public function mount($slug): string
    {
        return $this->slug = $slug;
    }

    public function updated($property)
    {
        $property = explode('.', $property);
        if (in_array($property[0], ['selected_filters', 'min_price', 'max_price'])) {
            $this->resetPage();
        }
    }

    public function changeSort()
    {
        $this->sortBy = isset($this->sortList[$this->sortBy]) ? $this->sortBy : 'default';
    }

    public function changeLimit()
    {
        $this->limitBy = in_array($this->limitBy, $this->limitList) ? $this->limitBy : $this->limitList[0];
        $this->resetPage();
    }

    public function render()
    {
        $category = Category::query()->where('slug', $this->slug)->firstOrFail();
        $ids = \App\Helpers\Category\Category::getIds($category->id) . $category->id;

        if (is_null($this->min_price) || is_null($this->max_price)) {
            $min_max_price = DB::table('products')
                ->select(DB::raw('min(price) as min_price, max(price) as max_price'))
                ->whereIn('category_id', explode(',', $ids))
                ->get();

            $this->min_price = $this->min_price ?? $min_max_price[0]->min_price;
            $this->max_price = $this->max_price ?? $min_max_price[0]->max_price;
        }

        $category_filters = DB::table('category_filters')
            ->select('category_filters.filter_group_id', 'filter_groups.title', 'filters.id as filter_id', 'filters.title as filter_title')
            ->join('filter_groups', 'category_filters.filter_group_id', '=', 'filter_groups.id')
            ->join('filters', 'filters.filter_group_id', '=', 'filter_groups.id')
            ->whereIn('category_filters.category_id', explode(',', $ids))
            //->groupBy('filters.id')
            ->get();
        $filter_groups = [];
        foreach ($category_filters as $filter) {
            $filter_groups[$filter->filter_group_id][] = $filter;
        }
//        dump($filter_groups);

        if ($this->selected_filters) {
            $cnt_filter_groups = DB::table('filters')
                ->select(DB::raw('count(distinct filter_group_id) as cnt'))
                ->whereIn('id', $this->selected_filters)
                ->value('cnt');
        } else {
            $cnt_filter_groups = 1;
        }

        $products = Product::query()
            ->whereIn('category_id', explode(',', $ids))
            ->when($this->selected_filters, function (Builder $query) use ($cnt_filter_groups) {
                $query->leftJoin('product_filters', 'product_filters.product_id', '=', 'products.id')
                    ->whereIn('product_filters.filter_id', $this->selected_filters)
                    ->groupBy('products.id')
                    ->havingRaw('COUNT(DISTINCT product_filters.filter_group_id) >= ?', [$cnt_filter_groups]);
            })
            ->whereBetween('price', [$this->min_price, $this->max_price])
            ->orderBy($this->sortList[$this->sortBy]['order_field'], $this->sortList[$this->sortBy]['order_type'])
            ->paginate($this->limitBy);

        $breadcrumbs = \App\Helpers\Category\Category::getBreadcrumbs($category->id);

        return view('livewire.product.category-component' , [
            'products' => $products,
            'category' => $category,
            'breadcrumbs' => $breadcrumbs,
            'filter_groups' => $filter_groups,
        ]);
    }
}
