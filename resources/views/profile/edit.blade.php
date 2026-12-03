@extends('layouts.app')

@section('title', 'Профиль — GameShop')

@section('content')
<section class="wrap page-wrap">
    <div class="page-title"><div><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Мой профиль</h1></div><a class="text-link" href="{{ route('orders.index') }}">Мои заказы →</a></div>
    <form action="{{ route('profile.update') }}" method="POST" class="surface form-stack" style="max-width:720px">@csrf @method('PUT')
        <div class="form-grid">
            <label class="field-label">Логин<input name="login" value="{{ old('login', $user->login) }}" required></label>
            <label class="field-label">Электронная почта<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
            <label class="field-label">Имя<input name="first_name" value="{{ old('first_name', $user->first_name) }}" required></label>
            <label class="field-label">Фамилия<input name="last_name" value="{{ old('last_name', $user->last_name) }}" required></label>
            <label class="field-label">Отчество<input name="middle_name" value="{{ old('middle_name', $user->middle_name) }}"></label>
            <label class="field-label">Телефон<input name="phone" value="{{ old('phone', $user->phone) }}" required></label>
        </div>
        <button class="button" type="submit">Сохранить профиль</button>
    </form>
</section>
@endsection
