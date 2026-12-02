<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with(['items.variant.product', 'user'])->orderByDesc('order_date');
        if (!$user->isStaff()) {
            $query->where('user_id', $user->id);
        }
        $orders = $query->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = request()->user();
        if (!$user->isStaff() && $order->user_id !== $user->id) {
            abort(403);
        }
        $order->load(['items.variant.product', 'items.variant.size', 'user']);
        return view('orders.show', compact('order'));
    }

    // Оформление заказа из корзины
    public function checkout(Request $request)
    {
        $items = Cart::getItems();

        if (empty($items)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Корзина пуста.']);
        }

        $user = $request->user();

        // Проверяем остатки на складе перед оформлением
        foreach ($items as $item) {
            if ($item['variant']->quantity < $item['quantity']) {
                return redirect()->route('cart.index')->withErrors(['cart' => 'Товара ' . $item['variant']->product->name . ' не хватает на складе.']);
            }
        }

        DB::transaction(function () use ($items, $user) {
            // Создаем заказ
            $order = Order::create([
                'user_id'               => $user->id,
                'customer_last_name'    => $user->last_name,
                'customer_first_name'   => $user->first_name,
                'customer_middle_name'  => $user->middle_name,
                'order_date'            => now(),
                'total'                 => Cart::getTotal(),
            ]);

            // Переносим товары и списываем со склада
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $item['variant']->id,
                    'quantity'           => $item['quantity'],
                    'unit_price'         => $item['variant']->product->price,
                ]);

                $item['variant']->decrement('quantity', $item['quantity']);
            }
        });

        Cart::clear();

        return redirect()->route('orders.index')->with('success', 'Заказ успешно оформлен!');
    }

    public function destroy(Order $order)
    {
        $user = request()->user();
        if (!$user->isStaff() && $order->user_id !== $user->id) {
            abort(403);
        }
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Заказ удалён.');
    }
}