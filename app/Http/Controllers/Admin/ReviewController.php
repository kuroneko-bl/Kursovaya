<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()->with(['product', 'user'])->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Review $review): RedirectResponse
    {
        $review->update(['is_published' => ! $review->is_published]);

        return back()->with('success', 'Статус отзыва изменён.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён.');
    }
}
