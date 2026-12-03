<article class="product-card simple-product-card">
    <a class="product-art" href="{{ route('catalog.show', $product) }}">
        @if($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="product-placeholder">Изображение не добавлено</span>
        @endif
    </a>
    <div class="product-card-body">
        <div class="product-meta">{{ $product->category->name }}</div>
        <a class="product-name" href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
        <div class="product-card-bottom">
            <div>
                <strong class="price">{{ number_format((float)$product->price, 0, ',', ' ') }} ₽</strong>
                <div class="stock-label {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">{{ $product->stock > 0 ? 'В наличии' : 'Нет в наличии' }}</div>
            </div>
            @if($product->stock > 0)
                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST">@csrf<input type="hidden" name="quantity" value="1"><button class="button button-small" type="submit">В корзину</button></form>
                @else
                    <a class="text-link" href="{{ route('login') }}">Войти</a>
                @endauth
            @endif
        </div>
    </div>
</article>
