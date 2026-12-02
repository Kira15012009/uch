@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
<h1 class="page-title">Корзина</h1>

@if($errors->any())
    <div class="alert alert-error">
        <ul class="errors">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(empty($items))
    <p>Ваша корзина пуста. <a href="{{ route('home') }}">Перейти в каталог</a>.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Размер</th>
                <th>Цена</th>
                <th style="width: 120px;">Кол-во</th>
                <th>Сумма</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item['variant']->product->name }}</td>
                    <td>{{ rtrim(rtrim(number_format($item['variant']->size->value, 1, '.', ''), '0'), '.') }}</td>
                    <td>{{ number_format($item['variant']->product->price, 0, ',', ' ') }} ₽</td>
                    <td>
                        <form action="{{ route('cart.update') }}" method="POST" style="display:flex; gap:5px;">
                            @csrf
                            <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['variant']->quantity }}" style="width:60px; padding:4px;">
                            <button type="submit" class="btn btn-outline btn-sm">OK</button>
                        </form>
                    </td>
                    <td>{{ number_format($item['total'], 0, ',', ' ') }} ₽</td>
                    <td>
                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                            <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">Итого:</th>
                <th colspan="2">{{ number_format($total, 0, ',', ' ') }} ₽</th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px; display:flex; justify-content: flex-end;">
        <form action="{{ route('orders.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="font-size: 18px; padding: 12px 24px;">Оформить заказ</button>
        </form>
    </div>
@endif
@endsection