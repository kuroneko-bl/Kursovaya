@extends('layouts.app')

@section('title', 'Справочники — GameShop')

@section('content')
<section class="wrap page-wrap"><div class="page-title"><div><span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span><h1>Справочники</h1></div><a class="text-link" href="{{ route('admin.dashboard') }}">← Обзор</a></div><nav class="admin-nav"><a href="{{ route('admin.products.index') }}">Товары</a><a href="{{ route('admin.reviews.index') }}">Отзывы</a><a href="{{ route('admin.users.index') }}">Пользователи</a></nav>
<div class="reference-grid">
    @foreach(['categories' => ['Категории', $categories], 'brands' => ['Бренды', $brands], 'platforms' => ['Платформы', $platforms]] as $type => [$title, $records])
        <section class="surface reference-card"><h2>{{ $title }}</h2><form class="reference-add" action="{{ route('admin.references.store', $type) }}" method="POST">@csrf<input class="form-control" name="name" placeholder="Новое значение" required><button class="small-button" type="submit">Добавить</button></form>@foreach($records as $record)<div class="reference-item"><span>{{ $record->name }}</span><form action="{{ route('admin.references.destroy', [$type, $record->id]) }}" method="POST">@csrf @method('DELETE')<button class="remove-button" type="submit" aria-label="Удалить {{ $record->name }}">Удалить</button></form></div>@endforeach</section>
    @endforeach
</div></section>
@endsection
