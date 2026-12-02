@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
<h1 class="page-title">Каталог обуви</h1>

@if($canFilter)
<div class="filters">
    <form method="GET" action="{{ route('home') }}">
        <div>
            <label>Поиск</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Название, описание...">
        </div>
        <div>
            <label>Категория</label>
            <select name="category_id">
                <option value="">Все</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Подкатегория</label>
            <select name="subcategory_id">
                <option value="">Все</option>
                @foreach($subcategories as $sub)
                    <option value="{{ $sub->id }}" @selected(request('subcategory_id') == $sub->id)>{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Производство</label>
            <select name="manufacturer_id">
                <option value="">Все</option>
                @foreach($manufacturers as $man)
                    <option value="{{ $man->id }}" @selected(request('manufacturer_id') == $man->id)>{{ $man->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Цена от</label>
            <input type="number" name="price_from" value="{{ request('price_from') }}" min="0" step="0.01">
        </div>
        <div>
            <label>Цена до</label>
            <input type="number" name="price_to" value="{{ request('price_to') }}" min="0" step="0.01">
        </div>
        <div>
            <label>Сортировка</label>
            <select name="sort">
                <option value="name_asc" @selected(request('sort') === 'name_asc')>По названию (А→Я)</option>
                <option value="name_desc" @selected(request('sort') === 'name_desc')>По названию (Я→А)</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Цена (возр.)</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена (убыв.)</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Применить</button>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline">Сбросить</a>
        </div>
    </form>
</div>
@else
<div class="alert alert-success">
    Для поиска, фильтрации и сортировки <a href="{{ route('login') }}">войдите в систему</a>.
</div>
@endif

<div class="products-grid">
    @forelse($products as $product)
        @php $low = $product->low_stock; @endphp
        <div class="product-card {{ $low ? 'low-stock' : '' }}">
            <a href="{{ route('catalog.show', $product) }}">
                @if($product->image)
                    <img class="product-image" src="{{ asset('products/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-image" style="display:flex;align-items:center;justify-content:center;color:var(--muted);">Нет фото</div>
                @endif
            </a>
            <div class="product-body">
                <div class="product-name">
                    <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
                </div>
                <div class="product-meta">
                    {{ $product->category->name }} / {{ $product->subcategory->name }}<br>
                    {{ $product->manufacturer->name }}
                </div>
                <div class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
            </div>
        </div>
    @empty
        <p>Товары не найдены.</p>
    @endforelse
</div>

<div class="pagination">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection