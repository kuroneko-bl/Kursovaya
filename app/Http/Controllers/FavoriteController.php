<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()->favorites()
            ->with(['category', 'brand', 'platform'])
            ->where('is_active', true)
            ->paginate(12);

        return view('favorites.index', compact('products'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $request->user()->favorites()->toggle($product->id);

        return back()->with('success', 'Избранное обновлено.');
    }
}
