@extends('layouts.app')

@section('title', 'Товары — панель GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title">
        <div>
            <span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span>
            <h1>Товары</h1>
            <p class="help-text">Управление ассортиментом магазина</p>
        </div>
        <a class="button" href="{{ route('admin.products.create') }}">＋ Добавить товар</a>
    </div>

    <nav class="admin-nav" aria-label="Разделы панели администратора">
        <a href="{{ route('admin.products.index') }}" aria-current="page">Товары</a>
        <a href="{{ route('admin.orders.index') }}">Заказы</a>
    </nav>

    <div class="surface admin-products-surface">
        <div class="admin-products-heading">
            <div><strong>Ассортимент</strong><span>{{ $products->total() }} товаров</span></div>
        </div>
        <div class="table-scroll">
            <table class="data-table admin-products-table">
                <thead>
                    <tr>
                        <th class="product-column">Товар</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Остаток</th>
                        <th>В каталоге</th>
                        <th class="actions-column">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="admin-product-cell">
                                <div class="admin-product-identity">
                                    <div class="admin-product-thumb">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="" loading="lazy">
                                        @else
                                            <span>Нет фото</span>
                                        @endif
                                    </div>
                                    <div class="admin-product-name">
                                        <strong>{{ $product->name }}</strong>
                                        <span>{{ $product->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td class="price-cell">{{ number_format((float) $product->price, 0, ',', ' ') }} ₽</td>
                            <td><span class="stock-chip {{ $product->stock > 0 ? 'stock-available' : 'stock-empty' }}">{{ $product->stock }} шт.</span></td>
                            <td><span class="visibility-chip {{ $product->is_active ? 'is-visible' : 'is-hidden' }}">{{ $product->is_active ? 'Опубликован' : 'Скрыт' }}</span></td>
                            <td>
                                <div class="admin-product-actions">
                                    <a class="small-button" href="{{ route('admin.products.edit', $product) }}">Изменить</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить товар «{{ addslashes($product->name) }}»?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="remove-button" type="submit">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-table-cell">Товаров пока нет. Добавьте первый товар.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-wrap">{{ $products->links() }}</div>
</section>
@endsection
