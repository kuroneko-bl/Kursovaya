@extends('layouts.app')

@section('title', 'Управление магазином — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><div><span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span><h1>GameShop</h1></div><span class="help-text">Здравствуйте, {{ auth()->user()->first_name }}</span></div>
    <nav class="admin-nav"><a href="{{ route('admin.products.index') }}">Товары</a><a href="{{ route('admin.references.index') }}">Справочники</a><a href="{{ route('admin.reviews.index') }}">Отзывы ({{ $pendingReviewCount }})</a><a href="{{ route('admin.users.index') }}">Пользователи</a></nav>
    <div class="stats-grid"><article class="stat-card"><span>Товаров в каталоге</span><strong>{{ $productCount }}</strong></article><article class="stat-card"><span>Пользователей</span><strong>{{ $userCount }}</strong></article><article class="stat-card"><span>Оформленных заказов</span><strong>{{ $orderCount }}</strong></article><article class="stat-card"><span>Продажи, ₽</span><strong>{{ number_format((float)$salesTotal, 0, ',', ' ') }}</strong></article></div>
    <section class="surface"><div class="section-heading"><div><span class="eyebrow">ОТЧЁТ</span><h2>Последние заказы</h2></div><span class="help-text"><a class="text-link" href="{{ route('admin.orders.index') }}">Перейти к управлению заказами →</a></span></div><div class="table-scroll"><table class="data-table"><thead><tr><th>Номер</th><th>Дата</th><th>Статус</th><th>Сумма</th></tr></thead><tbody>@forelse($recentOrders as $order)<tr><td>{{ $order->number }}</td><td>{{ $order->created_at->format('d.m.Y') }}</td><td>{{ $order->statusLabel() }}</td><td>{{ number_format((float)$order->total, 0, ',', ' ') }} ₽</td></tr>@empty<tr><td colspan="4">Заказов пока нет.</td></tr>@endforelse</tbody></table></div></section>
</section>
@endsection
