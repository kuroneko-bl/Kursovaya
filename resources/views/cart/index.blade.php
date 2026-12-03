@extends('layouts.app')

@section('title', 'Корзина — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><h1>Корзина</h1><a class="text-link" href="{{ route('catalog.index') }}">← Продолжить покупки</a></div>
    @if($items === [])
        <div class="surface empty-state"><span>▣</span><h3>Корзина пока пуста</h3><p>Добавь в неё товары из каталога, чтобы оформить заказ.</p><a class="button" href="{{ route('catalog.index') }}">Открыть каталог</a></div>
    @else
        <div class="cart-layout">
            <div class="surface">
                @foreach($items as $item)
                    <article class="cart-line">
                        <a class="cart-thumb" href="{{ route('catalog.show', $item['product']) }}">@if($item['product']->image_path)<img src="{{ asset('storage/'.$item['product']->image_path) }}" alt="">@else🎮@endif</a>
                        <div><h3><a href="{{ route('catalog.show', $item['product']) }}">{{ $item['product']->name }}</a></h3><p>{{ $item['product']->brand->name }} · {{ number_format((float)$item['product']->price, 0, ',', ' ') }} ₽ / шт.</p><p>Количество: {{ $item['quantity'] }}</p></div>
                        <strong class="cart-line-price">{{ number_format($item['lineTotal'], 0, ',', ' ') }} ₽</strong>
                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">@csrf @method('DELETE')<button class="remove-button" type="submit">Убрать</button></form>
                    </article>
                @endforeach
            </div>
            <aside class="surface cart-summary"><h2>Ваш заказ</h2><div class="summary-row"><span>Товары</span><span>{{ count($items) }}</span></div><div class="summary-row summary-total"><span>Итого</span><strong>{{ number_format($total, 0, ',', ' ') }} ₽</strong></div><a class="button button-full" href="{{ route('checkout') }}">Перейти к оформлению</a></aside>
        </div>
    @endif
</section>
@endsection
