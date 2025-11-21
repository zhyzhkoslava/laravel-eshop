<?php

namespace App\Livewire\Admin\Category;


use App\Models\Category;
use App\Models\FilterGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[title('Edit Category')]
class CategoryEditComponent extends Component
{
    public Category $category;
    public string $title;
    public int $parent_id;
    public int $id;
    public $selectedCategoryFilters = [];

    public function mount(Category $category): void
    {
        $this->category = $category;
        $this->title = $category->title;
        $this->parent_id = $category->parent_id;
        $this->id = $category->id;
        $this->selectedCategoryFilters = DB::table('category_filters')
            ->where('category_id', $this->category->id)
            ->pluck('filter_group_id')
            ->toArray();
    }

    public function save()
    {
        $validatedData = $this->validate([
            'title' => 'required|max:255',
            'parent_id' => 'required|integer',
            'selectedCategoryFilters.*' => 'numeric',
        ]);

        try {
            DB::beginTransaction();

            $this->category->update($validatedData);
            DB::table('category_filters')
                ->where('category_id', '=', $this->category->id)
                ->delete();
            if (!empty($validatedData['selectedCategoryFilters'])) {
                $data = [];
                foreach ($validatedData['selectedCategoryFilters'] as $category_filter) {
                    $data[] = [
                        'category_id' => $this->category->id,
                        'filter_group_id' => $category_filter,
                    ];
                }
                DB::table('category_filters')->insert($data);
            }
            DB::commit();

            cache()->forget('categories_html');
            session()->flash('success', 'Category updated successfully');
            $this->redirectRoute('admin.categories.index', navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js("toastr.error('Error updating category')");
        }
    }

    public function render()
    {
        $filter_groups = FilterGroup::all();
        return view('livewire.admin.category.category-edit-component', compact('filter_groups'));
    }
}
