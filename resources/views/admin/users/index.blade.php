@extends('layouts.app')

@section('title', 'Пользователи — GameShop')

@section('content')
<section class="wrap page-wrap"><div class="page-title"><div><span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span><h1>Пользователи</h1></div><a class="text-link" href="{{ route('admin.dashboard') }}">← Обзор</a></div><nav class="admin-nav"><a href="{{ route('admin.products.index') }}">Товары</a><a href="{{ route('admin.references.index') }}">Справочники</a><a href="{{ route('admin.reviews.index') }}">Отзывы</a></nav><div class="surface table-scroll"><table class="data-table"><thead><tr><th>Имя</th><th>Логин</th><th>Электронная почта</th><th>Дата регистрации</th><th>Статус</th><th></th></tr></thead><tbody>@forelse($users as $user)<tr><td>{{ $user->first_name }} {{ $user->last_name }}</td><td>{{ $user->login }}</td><td>{{ $user->email }}</td><td>{{ $user->created_at->format('d.m.Y') }}</td><td>{{ $user->is_blocked ? 'Заблокирован' : 'Активен' }}</td><td><form action="{{ route('admin.users.block', $user) }}" method="POST">@csrf @method('PATCH')<button class="small-button" type="submit">{{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}</button></form></td></tr>@empty<tr><td colspan="6">Пользователей пока нет.</td></tr>@endforelse</tbody></table></div><div class="pagination-wrap">{{ $users->links() }}</div></section>
@endsection
