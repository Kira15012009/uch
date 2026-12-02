<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items.variant.product', 'items.variant.size', 'user'])->orderByDesc('order_date');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                // Используем ilike для PostgreSQL
                $q->where('customer_last_name', 'ilike', "%{$search}%")
                  ->orWhere('customer_first_name', 'ilike', "%{$search}%")
                  ->orWhere('customer_middle_name', 'ilike', "%{$search}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.variant.product', 'items.variant.size', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_last_name'   => ['required', 'string', 'max:100'],
            'customer_first_name'  => ['required', 'string', 'max:100'],
            'customer_middle_name' => ['nullable', 'string', 'max:100'],
            'order_date'           => ['required', 'date'],
        ]);

        $order->update($data);
        $order->recalculateTotal();

        return back()->with('success', 'Заказ обновлён.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Заказ удалён.');
    }
}