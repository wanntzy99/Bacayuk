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

        // Data notifikasi admin (kejadian 24 jam terakhir)
        Route::get('notifications/feed', function () {
            $since = now()->subDay();
            $events = collect();
            $add = fn ($key, $title, $text, $url) => $events->push(compact('key', 'title', 'text', 'url') + ['state' => '']);
            $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

            // Satu pesanan = satu popup, hanya selama masih menunggu tindakan admin
            $waiting = [
                \App\Models\Order::STATUS_PENDING_PAYMENT => 'Pesanan baru',
                \App\Models\Order::STATUS_AWAITING_VERIFICATION => 'Menunggu verifikasi pembayaran',
            ];
            foreach (\App\Models\Order::whereIn('status', array_keys($waiting))->oldest('updated_at')->get() as $o) {
                $events->push([
                    'key' => "order-{$o->id}",
                    'state' => $o->status,
                    'title' => $waiting[$o->status],
                    'text' => "{$o->order_number} · {$o->recipient_name} · {$rp($o->total_amount)}",
                    'url' => route('admin.orders.show', $o, false),
                ]);
            }
            foreach (\App\Models\Order::where('completed_at', '>=', $since)->where('status', \App\Models\Order::STATUS_COMPLETED)->get() as $o) {
                $add("done-{$o->id}", 'Pesanan selesai', "{$o->order_number} · {$o->recipient_name}", route('admin.orders.show', $o, false));
            }
            foreach (\App\Models\Review::with('book', 'user')->where('created_at', '>=', $since)->get() as $r) {
                $add("review-{$r->id}", 'Ulasan baru', "{$r->user?->name} memberi {$r->rating} bintang untuk {$r->book?->title}", route('admin.books.index', [], false));
            }
            foreach (\App\Models\User::where('role', \App\Models\User::ROLE_CUSTOMER)->where('created_at', '>=', $since)->get() as $u) {
                $add("member-{$u->id}", 'Member baru', $u->name, route('admin.dashboard', [], false));
            }
            foreach (\App\Models\Book::where('is_active', true)->where('stock', '<=', 3)->get() as $b) {
                $add("stock-{$b->id}-{$b->stock}", 'Stok menipis', "{$b->title} · sisa {$b->stock}", route('admin.books.edit', $b, false));
            }

            return response()->json($events->values());
        })->name('notifications.feed');

        // Etalase versi admin: lihat saja, tanpa keranjang dan pesanan
        Route::get('etalase', function (Request $request) {
            $q = trim((string) $request->query('q'));

            $books = \App\Models\Book::with('category')
                ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
                ->orderBy('title')
                ->paginate(12)
                ->withQueryString();

            return view('admin.etalase', compact('books', 'q'));
        })->name('storefront');

        Route::resource('books', AdminBookController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('publishers', AdminPublisherController::class)->except(['show']);
        Route::resource('promos', AdminPromoController::class)->except(['show']);

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order:order_number}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
        Route::patch('orders/{order:order_number}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    });
