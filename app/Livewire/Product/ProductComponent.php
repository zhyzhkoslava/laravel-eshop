<?php

namespace App\Livewire\Product;

use App\Helpers\Category\Category;
use App\Helpers\Traits\CartTrait;
use App\Models\FilterGroup;
use App\Models\Product;
use Livewire\Component;

class ProductComponent extends Component
{
    use CartTrait;
    
    public string $slug = '';

    public function mount($slug)
    {
        $this->slug = $slug;
    }
    public function render()
    {
        $product = Product::query()
            ->where('slug', $this->slug)
            ->firstOrFail();

        $related_products = Product::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(8)
            ->get();

        $breadcrumbs = Category::getBreadcrumbs($product->category_id);

        $attributes = FilterGroup::query()
            ->join('filters', 'filters.filter_group_id', '=', 'filter_groups.id')
            ->join('product_filters', 'product_filters.filter_id', '=', 'filters.id')
            ->where('product_filters.product_id', $product->id)
            ->selectRaw('filter_groups.title AS filter_group_title, GROUP_CONCAT(filters.title, ", ") AS filters_title')
            ->groupBy('filter_groups.title')
            ->get();

        return view('livewire.product.product-component', [
            'product' => $product,
            'related_products' => $related_products,
            'breadcrumbs' => $breadcrumbs,
            'attributes' => $attributes,
        ]);
    }
}
