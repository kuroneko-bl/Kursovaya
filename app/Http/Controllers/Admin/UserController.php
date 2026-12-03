<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->where('is_admin', false)->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin || $user->id === $request->user()->id, 403);
        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back()->with('success', $user->is_blocked ? 'Пользователь заблокирован.' : 'Блокировка снята.');
    }
}
