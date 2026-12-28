<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Services\CartService;
use App\Services\ShippingCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(): View|RedirectResponse
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Admin tidak dapat melakukan checkout.');
        }

        $items = $this->cartService->getItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $items->sum('subtotal');
        $totalWeight = $items->sum('weight_grams');
        $user = Auth::user();
        $zones = ShippingCalculator::ZONES;
        $couriers = ShippingCalculator::COURIERS;
        $bankAccounts = ShippingCalculator::BANK_ACCOUNTS;

        $activePromos = Promo::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_from')->orWhere('valid_from', '<=', now()))
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()))
            ->get();

        return view('store.checkout', compact(
            'items',
            'subtotal',
            'totalWeight',
            'user',
            'zones',
            'couriers',
            'bankAccounts',
            'activePromos'
        ));
    }

    public function validatePromo(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $items = $this->cartService->getItems();
        $subtotal = (int) $items->sum('subtotal');

        if ($code === '') {
            return response()->json([
                'valid' => false,
                'discount' => 0,
                'message' => 'Masukkan kode promo terlebih dahulu.',
            ]);
        }

        $promo = Promo::where('code', $code)->first();
        if (! $promo) {
            return response()->json([
                'valid' => false,
                'discount' => 0,
                'message' => "Kode promo \"{$code}\" tidak ditemukan.",
            ]);
        }

        $evaluation = $promo->evaluateForSubtotal($subtotal);

        return response()->json([
            'valid' => $evaluation['valid'],
            'discount' => $evaluation['discount'],
            'message' => $evaluation['message'],
            'promo_code' => $promo->code,
            'promo_name' => $promo->name,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            abort(403, 'Admin tidak dapat membuat pesanan pembeli.');
        }

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:25'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:10'],
            'shipping_zone' => ['required', Rule::in(array_keys(ShippingCalculator::ZONES))],
            'shipping_courier' => ['required', Rule::in(array_keys(ShippingCalculator::COURIERS))],
            'bank_name' => ['required', Rule::in(array_keys(ShippingCalculator::BANK_ACCOUNTS))],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_city.required' => 'Kota pengiriman wajib diisi.',
            'shipping_postal_code.required' => 'Kode pos wajib diisi.',
            'shipping_zone.required' => 'Wilayah pengiriman wajib dipilih.',
            'shipping_courier.required' => 'Kurir pengiriman wajib dipilih.',
            'bank_name.required' => 'Bank tujuan transfer wajib dipilih.',
        ]);

        $cartItems = $this->cartService->getItems();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        try {
            $order = DB::transaction(function () use ($user, $validated, $cartItems) {
                $bookIds = $cartItems->pluck('book.id')->all();
                $lockedBooks = Book::whereIn('id', $bookIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $totalWeight = 0;
                $preparedLines = [];

                foreach ($cartItems as $line) {
                    $book = $lockedBooks->get($line->book->id);
                    if (! $book || ! $book->is_active) {
                        throw new \RuntimeException("Buku \"{$line->book->title}\" sudah tidak tersedia.");
                    }

                    if ($book->stock < $line->quantity) {
                        throw new \RuntimeException("Stok \"{$book->title}\" tersisa {$book->stock} eksemplar.");
                    }

                    $unitPrice = $book->effective_price;
                    $lineSubtotal = $unitPrice * $line->quantity;

                    $subtotal += $lineSubtotal;
                    $totalWeight += $book->weight_grams * $line->quantity;

                    $preparedLines[] = [
                        'book' => $book,
                        'quantity' => $line->quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                $promo = null;
                $discountAmount = 0;
                $promoCodeInput = strtoupper(trim((string) ($validated['promo_code'] ?? '')));

                if ($promoCodeInput !== '') {
                    $promo = Promo::where('code', $promoCodeInput)->lockForUpdate()->first();
                    if (! $promo) {
                        throw new \RuntimeException("Kode promo \"{$promoCodeInput}\" tidak valid.");
                    }
                    $eval = $promo->evaluateForSubtotal($subtotal);
                    if (! $eval['valid']) {
                        throw new \RuntimeException($eval['message']);
                    }
                    $discountAmount = $eval['discount'];
                }

                $shippingCost = ShippingCalculator::calculate(
                    $validated['shipping_zone'],
                    $validated['shipping_courier'],
                    $totalWeight
                );

                $totalAmount = max(0, $subtotal - $discountAmount) + $shippingCost;

                $orderNumber = 'BY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)) . random_int(10, 99);

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => $user->id,
                    'promo_id' => $promo?->id,
                    'promo_code' => $promo?->code,
                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_city' => $validated['shipping_city'],
                    'shipping_postal_code' => $validated['shipping_postal_code'],
                    'shipping_zone' => $validated['shipping_zone'],
                    'shipping_courier' => $validated['shipping_courier'],
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'payment_method' => 'bank_transfer',
                    'bank_name' => $validated['bank_name'],
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($preparedLines as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $item['book']->id,
                        'book_title' => $item['book']->title,
                        'book_author' => $item['book']->author,
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['book']->decrement('stock', $item['quantity']);
                }

                if ($promo) {
                    $promo->increment('used_count');
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->cartService->clear();

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat! Silakan lakukan transfer bank dan konfirmasi pembayaran.");
    }
}
