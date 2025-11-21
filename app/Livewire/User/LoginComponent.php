<?php

namespace App\Livewire\User;

use Auth;
use Livewire\Component;

class LoginComponent extends Component
{
    public $email;
    public $password;
    public function login()
    {
        $validated = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($validated)) {
            session()->flash('success', 'You are now logged in');
            $this->redirectRoute('home', true);
        } else {
            $this->js("toastr.error('Wrong email or password')");
            $this->reset();
        }
    }
    public function render()
    {
        return view('livewire.user.login-component');
    }
}
