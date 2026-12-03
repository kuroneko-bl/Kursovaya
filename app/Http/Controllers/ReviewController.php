<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        if ($request->user()->reviews()->where('product_id', $product->id)->exists()) {
            return back()->withErrors(['review' => 'Ты уже оставил отзыв на этот товар.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:5', 'max:1500'],
        ], [
            'rating.between' => 'Оценка должна быть от 1 до 5.',
            'body.min' => 'Отзыв должен содержать не менее 5 символов.',
        ]);

        $request->user()->reviews()->create($validated + [
            'product_id' => $product->id,
            'is_published' => false,
        ]);

        return back()->with('success', 'Отзыв отправлен на проверку.');
    }
}
