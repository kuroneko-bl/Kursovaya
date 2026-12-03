@extends('layouts.app')

@section('title', 'Избранное — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><div><span class="eyebrow">СОХРАНЁННЫЕ ТОВАРЫ</span><h1>Избранное</h1></div><a class="button button-small" href="{{ route('catalog.index') }}">К каталогу</a></div>
    @if($products->isEmpty())
        <div class="surface empty-state"><span>♡</span><h3>Здесь пока пусто</h3><p>Нажимай сердечко на товарах, чтобы сохранить их.</p><a class="button" href="{{ route('catalog.index') }}">Смотреть каталог</a></div>
    @else
        <div class="product-grid">@foreach($products as $product)@include('catalog._product-card', ['product' => $product, 'favoriteIds' => [$product->id]])@endforeach</div>
        <div class="pagination-wrap">{{ $products->links() }}</div>
    @endif
</section>
@endsection
