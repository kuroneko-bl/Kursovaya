@extends('layouts.app')

@section('title', 'GameShop — каталог')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title">
        <h1>Каталог товаров</h1>
    </div>

    <nav class="category-strip simple-category-strip" aria-label="Фильтр по категориям">
        <a class="category-pill @if(empty($filters['category_id'])) selected @endif" href="{{ route('catalog.index') }}">Все товары</a>
        @foreach($categories as $category)
            <a class="category-pill @if((string)($filters['category_id'] ?? '') === (string)$category->id) selected @endif"
               href="{{ route('catalog.index', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
        @endforeach
    </nav>

    @if($products->isEmpty())
        <div class="surface empty-state"><h2>Товары не найдены</h2><p>В этой категории пока нет товаров.</p></div>
    @else
        <div class="product-grid simple-product-grid">
            @foreach($products as $product)
                @include('catalog._product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $products->links() }}</div>
    @endif
</section>
@endsection
