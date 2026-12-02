<?php

namespace App\Models;

class Cart
{
    public static function add($variantId, $quantity)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$variantId])) {
            $cart[$variantId] += $quantity;
        } else {
            $cart[$variantId] = $quantity;
        }
        
        session()->put('cart', $cart);
    }

    public static function remove($variantId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session()->put('cart', $cart);
        }
    }

    public static function clear()
    {
        session()->forget('cart');
    }

    public static function getItems()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return [];
        }

        $variants = ProductVariant::with('product', 'size')->whereIn('id', array_keys($cart))->get();
        $items = [];

        foreach ($variants as $variant) {
            $items[] = [
                'variant' => $variant,
                'quantity' => $cart[$variant->id],
                'total' => $variant->product->price * $cart[$variant->id],
            ];
        }

        return $items;
    }

    public static function getTotal()
    {
        $items = self::getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['total'];
        }
        return $total;
    }
}