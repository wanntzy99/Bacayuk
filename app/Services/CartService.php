<?php

namespace App\Services;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    private const SESSION_KEY = 'bacayuk_guest_cart';

    /**
     * Return cart lines normalized as Collection of objects:
     * { book: Book, quantity: int, unit_price: int, subtotal: int, weight_grams: int }.
     */
    public function getItems(): Collection
    {
        if (Auth::check()) {
            $items = CartItem::with(['book.category', 'book.publisher'])
                ->where('user_id', Auth::id())
                ->get()
                ->filter(fn (CartItem $item) => $item->book && $item->book->is_active);

            return $items->map(function (CartItem $item) {
                $qty = min($item->quantity, max(0, $item->book->stock));
                $unitPrice = $item->book->effective_price;

                return (object) [
                    'book' => $item->book,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $unitPrice * $qty,
                    'weight_grams' => $item->book->weight_grams * $qty,
                ];
            })->filter(fn ($line) => $line->quantity > 0)->values();
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (empty($sessionCart)) {
            return collect();
        }

        $books = Book::with(['category', 'publisher'])
            ->whereIn('id', array_keys($sessionCart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $lines = collect();
        foreach ($sessionCart as $bookId => $qty) {
            $book = $books->get((int) $bookId);
            if (! $book || $book->stock <= 0) {
                continue;
            }
            $clampedQty = min((int) $qty, $book->stock);
            if ($clampedQty <= 0) {
                continue;
            }
            $unitPrice = $book->effective_price;
            $lines->push((object) [
                'book' => $book,
                'quantity' => $clampedQty,
                'unit_price' => $unitPrice,
                'subtotal' => $unitPrice * $clampedQty,
                'weight_grams' => $book->weight_grams * $clampedQty,
            ]);
        }

        return $lines;
    }

    public function getTotalQuantity(): int
    {
        if (Auth::check()) {
            return (int) CartItem::where('user_id', Auth::id())->sum('quantity');
        }

        return (int) array_sum(session(self::SESSION_KEY, []));
    }

    /**
     * Add quantity of a book to cart while enforcing stock limit.
     *
     * @return array{ok: bool, message: string}
     */
    public function add(Book $book, int $quantity = 1): array
    {
        if (! $book->is_active) {
            return ['ok' => false, 'message' => 'Buku tidak tersedia di katalog.'];
        }

        if ($book->stock <= 0) {
            return ['ok' => false, 'message' => 'Stok buku ini sedang habis.'];
        }

        $quantity = max(1, $quantity);

        if (Auth::check()) {
            $item = CartItem::firstOrNew([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
            ]);

            $newQty = ($item->exists ? $item->quantity : 0) + $quantity;
            if ($newQty > $book->stock) {
                $item->quantity = $book->stock;
                $item->save();
                return ['ok' => true, 'message' => "Jumlah disesuaikan ke stok maksimal ({$book->stock} eks)."];
            }

            $item->quantity = $newQty;
            $item->save();

            return ['ok' => true, 'message' => "\"{$book->title}\" ditambahkan ke keranjang."];
        }

        $cart = session(self::SESSION_KEY, []);
        $current = (int) ($cart[$book->id] ?? 0);
        $newQty = $current + $quantity;

        if ($newQty > $book->stock) {
            $cart[$book->id] = $book->stock;
            session([self::SESSION_KEY => $cart]);
            return ['ok' => true, 'message' => "Jumlah disesuaikan ke stok maksimal ({$book->stock} eks)."];
        }

        $cart[$book->id] = $newQty;
        session([self::SESSION_KEY => $cart]);

        return ['ok' => true, 'message' => "\"{$book->title}\" ditambahkan ke keranjang."];
    }

    /**
     * Update exact quantity for a book in cart (0 removes it).
     *
     * @return array{ok: bool, message: string}
     */
    public function update(Book $book, int $quantity): array
    {
        if ($quantity <= 0) {
            $this->remove($book->id);
            return ['ok' => true, 'message' => "\"{$book->title}\" dihapus dari keranjang."];
        }

        if ($quantity > $book->stock) {
            $quantity = max(1, $book->stock);
            $note = "Stok maksimal hanya {$book->stock} eksemplar.";
        } else {
            $note = 'Jumlah keranjang diperbarui.';
        }

        if (Auth::check()) {
            CartItem::updateOrCreate(
                ['user_id' => Auth::id(), 'book_id' => $book->id],
                ['quantity' => $quantity]
            );
        } else {
            $cart = session(self::SESSION_KEY, []);
            $cart[$book->id] = $quantity;
            session([self::SESSION_KEY => $cart]);
        }

        return ['ok' => true, 'message' => $note];
    }

    public function remove(int $bookId): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->where('book_id', $bookId)->delete();
            return;
        }

        $cart = session(self::SESSION_KEY, []);
        unset($cart[$bookId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        }
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Merge guest session cart into database cart after login or registration.
     */
    public function mergeGuestCartIntoUser(User $user): void
    {
        $guestCart = session(self::SESSION_KEY, []);
        if (empty($guestCart)) {
            return;
        }

        $books = Book::whereIn('id', array_keys($guestCart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        foreach ($guestCart as $bookId => $qty) {
            $book = $books->get((int) $bookId);
            if (! $book || $book->stock <= 0) {
                continue;
            }

            $item = CartItem::firstOrNew([
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);

            $combined = ($item->exists ? $item->quantity : 0) + (int) $qty;
            $item->quantity = min($combined, $book->stock);
            $item->save();
        }

        session()->forget(self::SESSION_KEY);
    }
}
