@extends('layouts.app')

@section('title', 'Заказ №' . ($order->number ?? $order->id))

@section('content')
<a href="{{ route('admin.orders.index') }}" class="btn-back">
    <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
    К списку заказов
</a>

<h1 class="page-title">Заказ №{{ $order->number ?? $order->id }}</h1>

@if(auth()->user()->isAdmin())
<div class="form-box" style="max-width:none; margin-bottom: 30px;">
    <h3>Редактирование заказа</h3>
    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Фамилия</label>
            <input type="text" name="customer_last_name" value="{{ old('customer_last_name', $order->customer_last_name) }}" required>
        </div>
        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="customer_first_name" value="{{ old('customer_first_name', $order->customer_first_name) }}" required>
        </div>
        <div class="form-group">
            <label>Отчество</label>
            <input type="text" name="customer_middle_name" value="{{ old('customer_middle_name', $order->customer_middle_name) }}">
        </div>
        <div class="form-group">
            <label>Дата заказа</label>
            <input type="date" name="order_date" value="{{ $order->order_date->format('Y-m-d') }}" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </div>
    </form>
</div>
@endif

<h3>Состав заказа</h3>
<table class="table">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Размер</th>
            <th>Кол-во</th>
            <th>Цена за ед.</th>
            <th>Сумма</th>
            @if(auth()->user()->isAdmin())
                <th>Действия</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->variant->product->name }}</td>
                <td>{{ rtrim(rtrim(number_format($item->variant->size->value, 1, '.', ''), '0'), '.') }}</td>
                <td>
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('admin.orders.items.update', [$order, $item]) }}" method="POST" style="display:flex; gap:5px; align-items:center;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width:70px; padding:4px;">
                            <button type="submit" class="btn btn-outline btn-sm">OK</button>
                        </form>
                    @else
                        {{ $item->quantity }}
                    @endif
                </td>
                <td>{{ number_format($item->unit_price, 0, ',', ' ') }} ₽</td>
                <td>{{ number_format($item->line_total, 0, ',', ' ') }} ₽</td>
                @if(auth()->user()->isAdmin())
                    <td>
                        <form action="{{ route('admin.orders.items.destroy', [$order, $item]) }}" method="POST" onsubmit="return confirm('Удалить этот товар из заказа?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" style="text-align:right;">Итого:</th>
            <th>{{ number_format($order->total, 0, ',', ' ') }} ₽</th>
            @if(auth()->user()->isAdmin()) <th></th> @endif
        </tr>
    </tfoot>
</table>
@endsection