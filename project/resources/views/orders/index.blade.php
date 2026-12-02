@extends('layouts.app')

@section('title', 'Мои заказы')

@section('content')
<h1 class="page-title">Мои заказы</h1>

@forelse($orders as $order)
    <div class="order-card">
        <div class="order-card-head">
            <div>
                <strong>Заказ №{{ $order->number ?? $order->id }}</strong>
                от {{ $order->order_date->format('d.m.Y') }}
                <div style="color:var(--muted);font-size:14px;">{{ $order->customer_full_name }}</div>
            </div>
            <div>
                <span class="order-total">{{ number_format($order->total, 0, ',', ' ') }} ₽</span>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Состав</a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить заказ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                </form>
            </div>
        </div>
        <div style="font-size:14px;color:var(--muted);">
            Позиций: {{ $order->items->count() }}
        </div>
    </div>
@empty
    <p>У вас ещё нет заказов.</p>
@endforelse

<div class="pagination">{{ $orders->links() }}</div>
@endsection