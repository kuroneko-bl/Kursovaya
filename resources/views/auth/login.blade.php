@extends('layouts.app')

@section('title', 'Вход — GameShop')

@section('content')
<section class="auth-shell"><div class="auth-card"><span class="eyebrow">РАДЫ ВИДЕТЬ СНОВА</span><h1>Войти в GameShop</h1><form action="{{ route('login.store') }}" method="POST" class="form-stack">@csrf<label class="field-label">Логин<input name="login" value="{{ old('login') }}" autocomplete="username" required autofocus></label><label class="field-label">Пароль<input type="password" name="password" autocomplete="current-password" required></label><button class="button button-full" type="submit">Войти</button></form><p class="auth-foot">Ещё нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p></div></section>
@endsection
