<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'min:6', 'max:40', 'alpha_num:ascii', 'unique:users,login'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'login.min' => 'Логин должен содержать не менее 6 символов.',
            'login.alpha_num' => 'В логине допустимы только латинские буквы и цифры.',
            'login.unique' => 'Такой логин уже занят.',
            'email.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
        ]);

        $user = User::create($validated + ['is_admin' => false, 'is_blocked' => false]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')->with('success', 'Аккаунт создан. Добро пожаловать!');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Введите логин.',
            'password.required' => 'Введите пароль.',
        ]);

        if (Auth::attempt($credentials + ['is_blocked' => false])) {
            $request->session()->regenerate();

            return redirect()->intended(route('catalog.index'));
        }

        return back()->withErrors(['login' => 'Проверьте логин и пароль.'])->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog.index');
    }
}
