<?php

namespace App\Helpers\Cart;

use App\Helpers\Traits\CartTrait;
use App\Models\Product;

class Cart
{
    use CartTrait;

    public static function add2Cart(int $product_id, int $qty = 1): bool
    {
        $added = false;

        if (self::hasProductInCart($product_id)) {
            session(["cart.{$product_id}.qty" => session("cart.{$product_id}.qty") + $qty]);
            $added = true;
        } else {
            $product = Product::query()->find($product_id);
            if ($product) {
                $new_product = [
                    'title' => $product->title,
                    'slug'  => $product->slug,
                    'image' => $product->getImage(),
                    'price' => $product->price,
                    'qty'   => $qty,
                ];

                session(["cart.{$product_id}" => $new_product]);
                $added = true;
            }
        }

        return $added;
    }

    public static function getCartQtyItems(): int
    {
        return count(self::getCart());
    }

    public static function getCartQtyTotal(): int
    {
        $cart = self::getCart();
        return array_sum(array_column($cart, 'qty'));
    }

    public static function hasProductInCart(int $product_id): bool
    {
        return session()->has("cart.$product_id");
    }

    public static function getCartTotalSum(): int
    {
        $total = 0;

        foreach (self::getCart() as $product) {
            $total += $product['price'] * $product['qty'];
        }

        return $total;
    }

    public static function removeProductFromCart(int $product_id): bool
    {
        if (self::hasProductinCart($product_id)) {
            session()->forget("cart.$product_id");
            return true;
        }
        return false;
    }
    public static function updateItemQty(int $product_id, int $qty): bool
    {
        $updated = false;
        if (self::hasProductInCart($product_id)) {
            session(["cart.{$product_id}.qty" => $qty]);
            $updated = true;
        }

        return $updated;
    }

    public static function clearCart()
    {
        return session()->forget("cart");
    }
}
