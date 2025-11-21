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
#[title('Create Category')]
class CategoryCreateComponent extends Component
{
    public string $title;
    public int $parent_id = 0;
    public array $selectedCategoryFilters = [];

    public function save()
    {
        $validatedData = $this->validate([
            'title' => 'required|max:255',
            'parent_id' => 'required|integer',
            'selectedCategoryFilters.*' => 'numeric',
        ]);

        try {
            DB::beginTransaction();

            $category = Category::query()->create($validatedData);

            if (!empty($validated['selectedCategoryFilters'])) {
                $data = [];
                foreach ($validated['selectedCategoryFilters'] as $category_filter) {
                    $data[] = [
                        'category_id' => $category->id,
                        'filter_group_id' => $category_filter,
                    ];
                }
                DB::table('category_filters')->insert($data);
            }

        cache()->forget('categories_html');
        session()->flash('success', 'Category created successfully!');
        $this->redirectRoute('admin.categories.index', navigate: true);

        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js("toastr.error('Error saving category')");
        }

    }

    public function render()
    {
        $filter_groups = FilterGroup::all();
        return view('livewire.admin.category.category-create-component', compact('filter_groups'));
    }
}
