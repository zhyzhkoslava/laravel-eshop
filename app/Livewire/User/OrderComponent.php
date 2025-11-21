<?php

namespace App\Livewire\User;

use App\Models\Order;
use Livewire\Component;

class OrderComponent extends Component
{

    public function render()
    {
        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate();

        return view('livewire.user.order-component', [
            'orders' => $orders
        ]);
    }
}
