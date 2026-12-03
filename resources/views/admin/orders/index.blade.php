@extends('layouts.app')

@section('title', 'Заказы — панель GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title">
        <div>
            <span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span>
            <h1>Заказы покупателей</h1>
            <p class="help-text">Все заказы пользователей и управление их статусами</p>
        </div>
        <a class="button button-small" href="{{ route('admin.products.index') }}">К товарам</a>
    </div>

    <nav class="admin-nav" aria-label="Разделы панели администратора">
        <a href="{{ route('admin.products.index') }}">Товары</a>
        <a href="{{ route('admin.orders.index') }}" aria-current="page">Заказы</a>
    </nav>

    <div class="admin-order-list">
        @forelse($orders as $order)
            <article class="surface admin-order-card">
                <header class="admin-order-head">
                    <div>
                        <span class="eyebrow">ЗАКАЗ</span>
                        <h2>{{ $order->number }}</h2>
                        <p class="help-text">{{ $order->created_at->format('d.m.Y в H:i') }}</p>
                    </div>
                    <span class="status-pill {{ $order->status === \App\Models\Order::STATUS_COMPLETED ? 'status-completed' : 'status-processing' }}">
                        {{ $order->statusLabel() }}
                    </span>
                </header>

                <div class="admin-order-details">
                    <section>
                        <h3>Покупатель</h3>
                        <p><strong>{{ $order->user->first_name }} {{ $order->user->last_name }}</strong></p>
                        <p>{{ $order->user->email }}</p>
                        <p>{{ $order->user->phone }}</p>
                    </section>
                    <section>
                        <h3>Получение и оплата</h3>
                        <p>{{ $order->delivery_method === 'pickup' ? 'Самовывоз' : 'Доставка' }}</p>
                        @if($order->delivery_address)
                            <p>{{ $order->delivery_address }}</p>
                        @endif
                        <p>{{ $order->payment_method === 'cash_on_delivery' ? 'Наличными при получении' : 'Картой при получении' }}</p>
                    </section>
                </div>

                <div class="admin-order-products">
                    <h3>Состав заказа</h3>
                    @foreach($order->items as $item)
                        <div class="admin-order-product">
                            <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                            <strong>{{ number_format((float) $item->line_total, 0, ',', ' ') }} ₽</strong>
                        </div>
                    @endforeach
                </div>

                @if($order->comment)
                    <p class="admin-order-comment"><strong>Комментарий:</strong> {{ $order->comment }}</p>
                @endif

                <footer class="admin-order-footer">
                    <div class="admin-order-total">
                        <span>Итого</span>
                        <strong>{{ number_format((float) $order->total, 0, ',', ' ') }} ₽</strong>
                    </div>
                    <form class="admin-status-form" action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="status-{{ $order->id }}">Статус заказа {{ $order->number }}</label>
                        <select id="status-{{ $order->id }}" name="status">
                            <option value="{{ \App\Models\Order::STATUS_PROCESSING }}" @selected($order->status !== \App\Models\Order::STATUS_COMPLETED)>В процессе</option>
                            <option value="{{ \App\Models\Order::STATUS_COMPLETED }}" @selected($order->status === \App\Models\Order::STATUS_COMPLETED)>Завершён</option>
                        </select>
                        <button class="small-button" type="submit">Сохранить статус</button>
                    </form>
                </footer>
            </article>
        @empty
            <div class="surface empty-state">
                <h2>Заказов пока нет</h2>
                <p>Когда покупатели оформят заказы, они появятся здесь.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination-wrap">{{ $orders->links() }}</div>
</section>
@endsection
