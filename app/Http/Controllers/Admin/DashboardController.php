<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::query()->count(),
            'userCount' => User::query()->where('is_admin', false)->count(),
            'pendingReviewCount' => Review::query()->where('is_published', false)->count(),
            'orderCount' => Order::query()->where('status', '!=', Order::STATUS_CANCELLED)->count(),
            'salesTotal' => Order::query()->where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
            'recentOrders' => Order::query()->latest()->limit(8)->get(),
        ]);
    }
}
