<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Services\ShippingCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');

        $query = Order::with(['items.book'])
            ->where('user_id', Auth::id())
            ->latest();

        if ($status && array_key_exists($status, Order::statusLabels())) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();
        $statuses = Order::statusLabels();

        return view('store.orders.index', compact('orders', 'statuses', 'status'));
    }

    public function show(Order $order): View
    {
        $user = Auth::user();
        abort_unless($order->user_id === $user->id || $user->isAdmin(), 403);

        $order->load(['items.book', 'promo']);
        $bankAccounts = ShippingCalculator::BANK_ACCOUNTS;
        $selectedBank = $bankAccounts[$order->bank_name] ?? reset($bankAccounts);

        $existingReviews = Review::where('user_id', $order->user_id)
            ->whereIn('book_id', $order->items->pluck('book_id'))
            ->get()
            ->keyBy('book_id');

        return view('store.orders.show', compact(
            'order',
            'bankAccounts',
            'selectedBank',
            'existingReviews'
        ));
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return back()->with('error', 'Pesanan ini tidak berada dalam status Menunggu Pembayaran.');
        }

        $validated = $request->validate([
            'sender_bank' => ['required', 'string', 'max:60'],
            'sender_account_name' => ['required', 'string', 'max:120'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'sender_bank.required' => 'Nama bank pengirim wajib diisi.',
            'sender_account_name.required' => 'Nama pemilik rekening pengirim wajib diisi.',
            'payment_proof.mimes' => 'Bukti transfer harus berformat JPG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran file bukti transfer maksimal 2 MB.',
        ]);

        $proofPath = $order->payment_proof;
        if ($request->hasFile('payment_proof')) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order->update([
            'sender_bank' => $validated['sender_bank'],
            'sender_account_name' => $validated['sender_account_name'],
            'payment_proof' => $proofPath,
            'payment_confirmed_at' => now(),
            'status' => Order::STATUS_AWAITING_VERIFICATION,
        ]);

        return back()->with('success', 'Konfirmasi pembayaran berhasil dikirim! Status pesanan sekarang: Menunggu Verifikasi Admin.');
    }

    public function markReceived(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== Order::STATUS_SHIPPED) {
            return back()->with('error', 'Hanya pesanan berstatus Dikirim yang dapat ditandai selesai.');
        }

        $order->update([
            'status' => Order::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Terima kasih! Pesanan ditandai Selesai. Anda kini dapat memberikan ulasan buku.');
    }

    public function track(Request $request): View
    {
        $code = trim((string) $request->input('code', ''));
        $order = null;
        $notFound = false;

        if ($code !== '') {
            $order = Order::with(['items.book'])
                ->where('order_number', $code)
                ->orWhere('tracking_number', $code)
                ->first();

            if (! $order) {
                $notFound = true;
            }
        }

        return view('store.track', compact('code', 'order', 'notFound'));
    }
}
