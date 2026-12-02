<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::getItems();
        $total = Cart::getTotal();
        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::findOrFail($data['variant_id']);
        $cart = session()->get('cart', []);
        $currentQtyInCart = $cart[$variant->id] ?? 0;

        if ($variant->quantity < ($currentQtyInCart + $data['quantity'])) {
            return back()->withErrors(['quantity' => 'Недостаточно товара на складе. В корзине уже: ' . $currentQtyInCart]);
        }

        Cart::add($variant->id, $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину.');
    }

    public function remove(Request $request)
    {
        $request->validate(['variant_id' => 'required']);
        Cart::remove($request->variant_id);
        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'variant_id' => 'required',
            'quantity'   => 'required|integer|min:1'
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);
        if ($variant->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'На складе всего ' . $variant->quantity . ' шт.']);
        }

        Cart::add($request->variant_id, $request->quantity - (session('cart')[$request->variant_id] ?? 0));
        return back()->with('success', 'Количество обновлено.');
    }
}