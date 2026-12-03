<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Чудо Обувь') — Чудо Обувь</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь">
                <span>Чудо Обувь</span>
            </a>
            <nav class="nav">
                <a href="{{ route('home') }}">Каталог</a>
                @auth
                    <a href="{{ route('cart.index') }}">Корзина</a>
                    <a href="{{ route('orders.index') }}">Мои заказы</a>
                    @if(auth()->user()->isStaff())
                        <a href="{{ route('admin.orders.index') }}">Управление заказами</a>
                    @endif
                    <a href="{{ route('profile.edit') }}">Профиль</a>
                    <span class="user">{{ auth()->user()->full_name }} ({{ auth()->user()->role?->name }})</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            © {{ date('Y') }} Торговая компания «Чудо Обувь». Все цены в рублях.
        </div>
    </footer>
</body>
</html>