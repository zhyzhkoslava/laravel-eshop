<?php

namespace App\Helpers\Traits;

use App\Helpers\Cart\Cart;

trait CartTrait
{
    public $qty = 1;

    public function add2Cart(int $product_id, $qty = false)
    {
        $qty = $qty ? (int)$this->qty : 1;

        if ($qty < 1) {
            $qty = 1;
        }

        if (Cart::add2Cart($product_id, $qty))
        {
            $this->js("toastr.success('Product added to cart')");
            $this->dispatch('cart-updated');
        } else {
            $this->js("toastr.error('Ooops! Something went wrong')");
        }
    }

    public static function getCart(): array
    {
        return session('cart') ?: [];
    }

    public function removeFromCart(int $product_id)
    {
        if (Cart::removeProductFromCart($product_id)){
            $this->js("toastr.success('Product removed from cart successfully')");
            $this->dispatch('cart-updated');
        } else {
            $this->js("toastr.error('Ooops! Something went wrong')");
        }
    }


    public function updateItemQty(int $product_id, int $qty)
    {
        if ($qty <= 0)
        {
            $qty = 1;
        }

        if (Cart::updateItemQty($product_id, $qty)){
            $this->dispatch('cart-updated');
            $this->js('toastr.success', 'Qty updated!');
        } else {
            $this->js('toastr.error', 'Error updated!');
        }
    }

    public function clearCart()
    {
        Cart::clearCart();
        $this->dispatch('cart-updated');
        $this->js('toastr.success', 'Cart updated!');
    }

}
