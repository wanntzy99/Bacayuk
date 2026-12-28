<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\PublisherController as AdminPublisherController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Support\AppPort;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root route adapts to active port (8000 = Customer Storefront, 8001 = Admin Redirect)
Route::get('/', function (Request $request) {
    if (AppPort::isAdminPort($request)) {
        return Auth::check() && Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('login');
    }

    return app(CatalogController::class)->index($request);
})->name('home');

// Customer Storefront Routes (Port 8000)
Route::middleware('port:customer')->group(function () {
    Route::get('/books', [CatalogController::class, 'index'])->name('books.index');
    Route::get('/books/{book:slug}', [CatalogController::class, 'show'])->name('books.show');
    Route::get('/track', [OrderController::class, 'track'])->name('orders.track');

    // Shopping Cart (supports guests & logged-in customers)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{book}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{book}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{book}', [CartController::class, 'remove'])->name('cart.remove');

    // Customer Registration
    Route::middleware('guest')->group(function () {
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    });

    // Authenticated Customer Routes
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile.edit');
        Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/validate-promo', [CheckoutController::class, 'validatePromo'])->name('checkout.validate-promo');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order:order_number}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
        Route::post('/orders/{order:order_number}/mark-received', [OrderController::class, 'markReceived'])->name('orders.mark-received');

        Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });
});

// Shared Login & Logout (UI & role guard adapt automatically by port)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Optional /admin/login convenience route on Admin Port (8001)
Route::middleware(['port:admin', 'guest'])->get('/admin/login', function () {
    return redirect()->route('login');
})->name('admin.login');

// Admin Dashboard & Management Routes (Port 8001)
Route::middleware(['port:admin', 'auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('books', AdminBookController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('publishers', AdminPublisherController::class)->except(['show']);
        Route::resource('promos', AdminPromoController::class)->except(['show']);

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order:order_number}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
        Route::patch('orders/{order:order_number}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    });
