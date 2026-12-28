<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isCustomer()) {
            abort(403, 'Hanya pembeli yang dapat memberikan ulasan.');
        }

        $eligibleOrder = Order::where('user_id', $user->id)
            ->whereIn('status', [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED])
            ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))
            ->latest()
            ->first();

        if (! $eligibleOrder) {
            return back()->with('error', 'Anda hanya dapat mengulas buku dari pesanan yang sudah dikirim atau selesai.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'comment.required' => 'Tulis ulasan Anda mengenai buku ini.',
            'comment.min' => 'Ulasan minimal 5 karakter.',
        ]);

        Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'book_id' => $book->id,
            ],
            [
                'order_id' => $eligibleOrder->id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ]
        );

        return back()->with('success', "Ulasan Anda untuk \"{$book->title}\" berhasil disimpan!");
    }
}
