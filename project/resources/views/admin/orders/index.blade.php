@extends('layouts.app')

@section('title', 'Управление заказами')

@section('content')
<h1 class="page-title">Управление заказами</h1>

<div class="filters">
    <form method="GET" action="{{ route('admin.orders.index') }}">
        <div>
            <label>Поиск по ФИО</label>
            <input type="text" name="search" value="{{ request('search') }}">
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Искать</button>
        </div>
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Сбросить</a>
        </div>
    </form>
</div>

<table class="table">
    <thead>
        <tr>
            <th>№</th>
            <th>Дата</th>
            <th>Клиент</th>
            <th>Позиций</th>
            <th>Сумма</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->number ?? $order->id }}</td>
                <td>{{ $order->order_date->format('d.m.Y') }}</td>
                <td>{{ $order->customer_full_name }}</td>
                <td>{{ $order->items->count() }}</td>
                <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Просмотр</a>
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить заказ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Удалить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination">{{ $orders->links() }}</div>
@endsection