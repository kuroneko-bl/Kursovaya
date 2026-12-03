<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GameShop — магазин игровых товаров')</title>
    <meta name="description" content="Игровые консоли, игры и аксессуары в GameShop">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="header-main wrap simple-header">
            <a class="brand-mark" href="{{ route('catalog.index') }}">GameShop</a>
            <nav class="header-actions" aria-label="Главная навигация">
                @auth
                    <a href="{{ route('catalog.index') }}">Каталог</a>
                    <a href="{{ route('cart.index') }}">Корзина</a>
                    <a href="{{ route('orders.index') }}">Мои заказы</a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.products.index') }}">Товары</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="link-button" type="submit">Выйти</button></form>
                @else
                    <a href="{{ route('catalog.index') }}">Каталог</a>
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>
    <main>
        @if(session('success'))
            <div class="wrap flash flash-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="wrap flash flash-error">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
