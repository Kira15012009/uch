@extends('layouts.app')

@section('title', 'Заказ №' . ($order->number ?? $order->id))

@section('content')
<a href="{{ route('orders.index') }}" class="btn-back">
    <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
    К списку заказов
</a>

<h1 class="page-title">Заказ №{{ $order->number ?? $order->id }}</h1>
<p><strong>Дата:</strong> {{ $order->order_date->format('d.m.Y H:i') }}</p>
<p><strong>Клиент:</strong> {{ $order->customer_full_name }}</p>

<table class="table">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Размер</th>
            <th>Кол-во</th>
            <th>Цена за ед.</th>
            <th>Сумма</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->variant->product->name }}</td>
                <td>{{ rtrim(rtrim(number_format($item->variant->size->value, 1, '.', ''), '0'), '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 0, ',', ' ') }} ₽</td>
                <td>{{ number_format($item->line_total, 0, ',', ' ') }} ₽</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" style="text-align:right;">Итого:</th>
            <th>{{ number_format($order->total, 0, ',', ' ') }} ₽</th>
        </tr>
    </tfoot>
</table>
@endsection