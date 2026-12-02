@extends('layouts.app')

@section('title', $product->name)

@section('content')
<!-- Красивая кнопка "Назад" -->
<a href="{{ route('home') }}" class="btn-back">
    <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
    Назад в каталог
</a>

@php $low = $product->low_stock; @endphp
@if($low)
    <div class="alert alert-error">Внимание: осталось мало товара (≤ 3 шт. по всем размерам).</div>
@endif

<div class="product-detail">
    <div>
        @if($product->image)
            <img src="{{ asset('products/' . $product->image) }}" alt="{{ $product->name }}">
        @else
            <div style="aspect-ratio:1/1;background:#f9fafb;display:flex;align-items:center;justify-content:center;">Нет фото</div>
        @endif
    </div>
    <div>
        <h1 class="page-title" style="margin-top:0;">{{ $product->name }}</h1>
        <p><strong>Категория:</strong> {{ $product->category->name }} / {{ $product->subcategory->name }}</p>
        <p><strong>Производство:</strong> {{ $product->manufacturer->name }}</p>
        <p><strong>Цена:</strong> <span class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span></p>

        <h3>Доступные размеры</h3>
        <div class="sizes-list">
            @foreach($product->variants as $variant)
                <span class="size-chip {{ $variant->quantity <= 0 ? 'disabled' : '' }}">
                    {{ rtrim(rtrim(number_format($variant->size->value, 1, '.', ''), '0'), '.') }}
                    ({{ $variant->quantity }} шт.)
                </span>
            @endforeach
        </div>

        <h3>Описание</h3>
        <p>{{ $product->description }}</p>

        <h3>Состав</h3>
        <p>{{ $product->composition }}</p>

        @auth
            @if($product->variants->where('quantity', '>', 0)->isNotEmpty())
                <!-- Форма добавления в корзину -->
                <form method="POST" action="{{ route('cart.add') }}" style="margin-top:20px;">
                    @csrf
                    <div class="form-group">
                        <label>Размер и количество</label>
                        <select name="variant_id" required>
                            @foreach($product->variants->where('quantity', '>', 0) as $variant)
                                <option value="{{ $variant->id }}">
                                    Размер {{ rtrim(rtrim(number_format($variant->size->value, 1, '.', ''), '0'), '.') }}
                                    — {{ $variant->quantity }} шт.
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество</label>
                        <input type="number" name="quantity" value="1" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Добавить в корзину</button>
                </form>
            @else
                <p class="alert alert-error">Нет в наличии.</p>
            @endif
        @else
            <p style="margin-top: 20px;"><a href="{{ route('login') }}">Войдите</a>, чтобы оформить заказ.</p>
        @endauth
    </div>
</div>
@endsection