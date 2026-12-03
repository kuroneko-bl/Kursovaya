@extends('layouts.app')

@section('title', 'Товары — панель GameShop')

@section('content')
<section class="wrap page-wrap"><div class="page-title"><h1>Товары</h1><a class="button" href="{{ route('admin.products.create') }}">Добавить товар</a></div><div class="surface table-scroll"><table class="data-table"><thead><tr><th>Товар</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>В каталоге</th><th></th></tr></thead><tbody>@forelse($products as $product)<tr><td><strong>{{ $product->name }}</strong><div class="help-text">{{ $product->sku }}</div></td><td>{{ $product->category->name }}</td><td>{{ number_format((float)$product->price, 0, ',', ' ') }} ₽</td><td>{{ $product->stock }}</td><td>{{ $product->is_active ? 'Да' : 'Скрыт' }}</td><td class="table-actions"><a class="text-link" href="{{ route('admin.products.edit', $product) }}">Изменить</a><form class="inline-form" action="{{ route('admin.products.destroy', $product) }}" method="POST">@csrf @method('DELETE')<button class="remove-button" type="submit">Удалить</button></form></td></tr>@empty<tr><td colspan="6">Товаров нет.</td></tr>@endforelse</tbody></table></div><div class="pagination-wrap">{{ $products->links() }}</div></section>
@endsection
