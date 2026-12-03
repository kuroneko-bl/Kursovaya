@extends('layouts.app')

@section('title', $product->name.' — GameShop')

@section('content')
<section class="wrap page-wrap">
    <p class="breadcrumbs"><a href="{{ route('catalog.index') }}">Каталог</a> / {{ $product->category->name }}</p>
    <article class="surface simple-product-detail">
        <div class="detail-image">
            @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
            @else
                <span class="product-placeholder">Изображение не добавлено</span>
            @endif
        </div>
        <div class="detail-info">
            <div class="product-meta">{{ $product->category->name }}</div>
            <h1>{{ $product->name }}</h1>
            <p class="detail-stock {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">{{ $product->stock > 0 ? 'В наличии: '.$product->stock.' шт.' : 'Нет в наличии' }}</p>
            <p class="detail-price">{{ number_format((float)$product->price, 0, ',', ' ') }} ₽</p>
            <p class="detail-description">{{ $product->description }}</p>
            @if($product->stock > 0)
                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <label class="field-label">Количество<input type="number" name="quantity" min="1" max="{{ min(99, $product->stock) }}" value="1"></label>
                        <button class="button" type="submit">Добавить в корзину</button>
                    </form>
                @else
                    <a class="button" href="{{ route('login') }}">Войти, чтобы заказать</a>
                @endauth
            @endif
        </div>
    </article>
</section>
@endsection
