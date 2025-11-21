<?php

namespace App\Livewire\Admin\Filter;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Add Filter Group')]
class FilterGroupCreateComponent extends Component
{
    public string $title;

    public function save()
    {
        $validatedData = $this->validate([
            'title' => 'required|max:255|unique:filter_groups,title',
        ]);

        try {
            DB::beginTransaction();

            DB::table('filter_groups')->insert($validatedData);

            session()->flash('success', 'Filter group created successfully!');
            $this->redirectRoute('admin.filter-groups.index', navigate: true);

            DB::commit();
        } catch (\Exception $e)
        {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js("toastr.error('Error adding filter group')");
        }
    }

    public function render()
    {
        return view('livewire.admin.filter.filter-group-create-component');
    }
}
