<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Layout('components.layouts.admin')]
#[Title('Dashboard')]
class HomeComponent extends Component
{
    public function render()
    {
        $products_count = Product::query()->count();
        $users_count = User::query()->count();
        $orders_count = Order::query()->count();
        $orders_total = Order::query()->sum('total');

        return view('livewire.admin.home-component',
                    compact('products_count', 'users_count', 'orders_count', 'orders_total')
        );
    }
}
