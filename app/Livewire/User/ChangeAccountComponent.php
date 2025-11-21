<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class ChangeAccountComponent extends Component
{
    public string $name;
    public string $email;
    public string $password;

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function save()
    {
        $user = User::query()->findOrFail(auth()->user()->id);
        $validatedData = $this->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,'. auth()->id(),
            'password' => 'nullable|min:6',
        ]);

        if (!$validatedData['password']) {
            unset($validatedData['password']);
        }

        $user->update($validatedData);
        $this->js("toastr.success('Updated Successfully!')");
    }

    public function render()
    {
        return view('livewire.user.change-account-component');
    }
}
