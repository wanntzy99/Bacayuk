<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\CartService;
use App\Services\ShippingCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(): View
    {
        $items = $this->cartService->getItems();
        $subtotal = $items->sum('subtotal');
        $totalWeight = $items->sum('weight_grams');
        $totalQuantity = $items->sum('quantity');

        $zones = ShippingCalculator::ZONES;
        $couriers = ShippingCalculator::COURIERS;
        $estimatedShipping = $totalWeight > 0
            ? ShippingCalculator::calculate('Jabodetabek', 'JNE Reguler', $totalWeight)
            : 0;

        return view('store.cart', compact(
            'items',
            'subtotal',
            'totalWeight',
            'totalQuantity',
            'zones',
            'couriers',
            'estimatedShipping'
        ));
    }

    public function add(Request $request, Book $book): RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return back()->with('error', 'Akun Admin tidak dapat berbelanja. Gunakan akun Pembeli.');
        }

        $quantity = (int) $request->input('quantity', 1);
        $result = $this->cartService->add($book, $quantity);

        if (! $result['ok']) {
            return back()->with('error', $result['message']);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index')->with('success', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $result = $this->cartService->update($book, (int) $request->input('quantity'));

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(Book $book): RedirectResponse
    {
        $this->cartService->remove($book->id);

        return back()->with('success', "\"{$book->title}\" dihapus dari keranjang.");
    }
}
