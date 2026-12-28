<?php

namespace App\Providers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('layouts.app', function ($view) {
            $cartCount = app(CartService::class)->getTotalQuantity();
            $view->with('cartCount', $cartCount);
        });

        View::composer('layouts.admin', function ($view) {
            $awaitingCount = Order::where('status', Order::STATUS_AWAITING_VERIFICATION)->count();
            $view->with('awaitingVerificationCount', $awaitingCount);
        });
    }
}
