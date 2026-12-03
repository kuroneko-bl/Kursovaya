@extends('layouts.app')

@section('title', 'Мои заказы — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><div><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Мои заказы</h1></div><a class="button button-small" href="{{ route('catalog.index') }}">В каталог</a></div>
    @forelse($orders as $order)
        <article class="surface order-card">
            <div class="order-head"><div><div class="order-number">Заказ {{ $order->number }}</div><div class="help-text">{{ $order->created_at->format('d.m.Y в H:i') }} · {{ $order->delivery_method === 'pickup' ? 'Самовывоз' : 'Доставка' }}</div></div><span class="status-pill">{{ $order->statusLabel() }}</span></div>
            <div class="order-items">@foreach($order->items as $item)<div class="order-item"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>{{ number_format((float)$item->line_total, 0, ',', ' ') }} ₽</span></div>@endforeach</div>
            <div class="order-foot"><span>{{ $order->payment_method === 'cash_on_delivery' ? 'Наличными при получении' : 'Картой при получении' }}</span><strong>Итого: {{ number_format((float)$order->total, 0, ',', ' ') }} ₽</strong></div>
        </article>
    @empty
        <div class="surface empty-state"><span>▤</span><h3>Заказов пока нет</h3><p>Оформленные заказы появятся здесь.</p><a class="button" href="{{ route('catalog.index') }}">Выбрать товары</a></div>
    @endforelse
    <div class="pagination-wrap">{{ $orders->links() }}</div>
</section>
@endsection
