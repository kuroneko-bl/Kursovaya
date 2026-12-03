@extends('layouts.app')

@section('title', 'Оформление заказа — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><div><span class="eyebrow">ПОСЛЕДНИЙ ШАГ</span><h1>Оформление заказа</h1></div><a class="text-link" href="{{ route('cart.index') }}">← Вернуться в корзину</a></div>
    <div class="cart-layout">
        <form action="{{ route('checkout.store') }}" method="POST" class="surface form-stack">
            @csrf
            <div><span class="eyebrow">ДОСТАВКА</span><h2>Как получить заказ?</h2>
                <label class="radio-line"><input type="radio" name="delivery_method" value="pickup" @checked(old('delivery_method', 'pickup') === 'pickup')> Самовывоз из магазина</label>
                <label class="radio-line"><input type="radio" name="delivery_method" value="delivery" @checked(old('delivery_method') === 'delivery')> Доставка по адресу</label>
                <label class="field-label">Адрес доставки<input name="delivery_address" value="{{ old('delivery_address') }}" placeholder="Город, улица, дом"></label>
            </div>
            <div><span class="eyebrow">ОПЛАТА</span><h2>Способ оплаты</h2>
                <label class="radio-line"><input type="radio" name="payment_method" value="cash_on_delivery" @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')> Наличными при получении</label>
                <label class="radio-line"><input type="radio" name="payment_method" value="card_on_delivery" @checked(old('payment_method') === 'card_on_delivery')> Картой при получении</label>
            </div>
            <label class="field-label">Комментарий к заказу<textarea name="comment" rows="3" placeholder="Например, удобное время для доставки">{{ old('comment') }}</textarea></label>
            <button class="button" type="submit">Подтвердить заказ · {{ number_format($total, 0, ',', ' ') }} ₽</button>
            <p class="help-text">Онлайн-списание средств не выполняется. Оплата производится при получении.</p>
        </form>
        <aside class="surface cart-summary"><h2>Состав заказа</h2>@foreach($items as $item)<div class="summary-row"><span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span><strong>{{ number_format($item['lineTotal'], 0, ',', ' ') }} ₽</strong></div>@endforeach<div class="summary-row summary-total"><span>Итого</span><strong>{{ number_format($total, 0, ',', ' ') }} ₽</strong></div></aside>
    </div>
</section>
@endsection
