<?php

namespace App\Livewire\Admin\Filter;

use App\Models\FilterGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Edit Filter Group')]
class FilterGroupEditComponent extends Component
{
    public $filter_group;
    public $title;

    public function mount(FilterGroup $filter_group)
    {
        $this->filter_group = $filter_group;
        $this->title = $filter_group->title;
    }

    public function save()
    {
        $validatedData = $this->validate([
             'title' => 'required|max:255',
        ]);

        try {
            DB::beginTransaction();

            $this->filter_group->update($validatedData);

            session()->flash('success', 'Filter group edited successfully!');
            $this->redirectRoute('admin.filter-groups.index', navigate: true);

            DB::commit();
        } catch (\Exception $e)
        {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js("toastr.error('Error editing filter group')");
        }
    }

    public function render()
    {
        return view('livewire.admin.filter.filter-group-edit-component');
    }
}
