@extends('layouts.app')

@section('title', ($product->exists ? 'Изменить товар' : 'Добавить товар').' — GameShop')

@section('content')
<section class="wrap page-wrap"><div class="page-title"><div><span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span><h1>{{ $product->exists ? 'Изменить товар' : 'Новый товар' }}</h1></div><a class="text-link" href="{{ route('admin.products.index') }}">← К списку товаров</a></div>
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="surface form-stack">@csrf @if($product->exists)@method('PUT')@endif
    <div class="form-grid">
        <label class="field-label form-span">Название<input name="name" value="{{ old('name', $product->name) }}" required></label>
        <label class="field-label">Артикул<input name="sku" value="{{ old('sku', $product->sku) }}" required></label>
        <label class="field-label">Цена, ₽<input type="number" name="price" min="0" step="0.01" value="{{ old('price', $product->price) }}" required></label>
        <label class="field-label">Категория<select name="category_id" required><option value="">Выбери категорию</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id', $product->category_id) === (string)$category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label class="field-label">Бренд<select name="brand_id" required><option value="">Выбери бренд</option>@foreach($brands as $brand)<option value="{{ $brand->id }}" @selected((string)old('brand_id', $product->brand_id) === (string)$brand->id)>{{ $brand->name }}</option>@endforeach</select></label>
        <label class="field-label">Платформа<select name="platform_id"><option value="">Не указана</option>@foreach($platforms as $platform)<option value="{{ $platform->id }}" @selected((string)old('platform_id', $product->platform_id) === (string)$platform->id)>{{ $platform->name }}</option>@endforeach</select></label>
        <label class="field-label">Остаток<input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required></label>
        <label class="field-label form-span">Описание<textarea name="description" rows="4" required>{{ old('description', $product->description) }}</textarea></label>
        <label class="field-label form-span">
            Изображение товара
            <span class="help-text">Выберите файл с компьютера. Он автоматически загрузится в хранилище магазина; переименовывать его или вручную создавать папки не нужно. JPG, PNG или WebP, до 4 МБ.</span>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @required(!$product->exists)>
            @error('image')<span class="help-text" role="alert">{{ $message }}</span>@enderror
            <img data-image-preview class="current-image" src="{{ $product->image_path ? asset('storage/'.$product->image_path) : '' }}" @if(!$product->image_path)hidden @endif alt="Предпросмотр изображения">
        </label>
        <label class="radio-line"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Показывать в каталоге</label>
    </div>
    <button class="button" type="submit">{{ $product->exists ? 'Сохранить изменения' : 'Добавить товар' }}</button>
</form></section>
@endsection
