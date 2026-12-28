<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = (int) Order::whereIn('status', [
            Order::STATUS_PROCESSING,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED,
        ])->sum('total_amount');

        $awaitingVerificationCount = Order::where('status', Order::STATUS_AWAITING_VERIFICATION)->count();
        $processingCount = Order::where('status', Order::STATUS_PROCESSING)->count();
        $totalOrders = Order::count();
        $totalBooks = Book::count();
        $lowStockBooks = Book::with('category')->where('stock', '<=', 10)->orderBy('stock')->take(6)->get();
        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();
        $activePromosCount = Promo::where('is_active', true)->count();
        $categoriesCount = Category::count();
        $publishersCount = Publisher::count();

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'awaitingVerificationCount',
            'processingCount',
            'totalOrders',
            'totalBooks',
            'lowStockBooks',
            'totalCustomers',
            'activePromosCount',
            'categoriesCount',
            'publishersCount',
            'recentOrders'
        ));
    }
}
