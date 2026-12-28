<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items'])->latest();

        $status = $request->input('status');
        if ($status && array_key_exists($status, Order::statusLabels())) {
            $query->where('status', $status);
        }

        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('order_number', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $statuses = Order::statusLabels();

        return view('admin.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.book', 'promo']);
        $statuses = Order::statusLabels();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        if (! in_array($order->status, [Order::STATUS_PENDING_PAYMENT, Order::STATUS_AWAITING_VERIFICATION], true)) {
            return back()->with('error', 'Pesanan ini sudah diverifikasi atau tidak lagi menunggu pembayaran.');
        }

        $order->update([
            'status' => Order::STATUS_PROCESSING,
            'verified_at' => now(),
            'payment_confirmed_at' => $order->payment_confirmed_at ?? now(),
            'admin_notes' => $request->input('admin_notes', $order->admin_notes),
        ]);

        return back()->with('success', "Pembayaran pesanan {$order->order_number} terverifikasi! Status diubah ke Diproses.");
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::statusLabels()))],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $newStatus = $validated['status'];
        $trackingNumber = trim((string) ($validated['tracking_number'] ?? ''));

        if ($newStatus === Order::STATUS_SHIPPED && $trackingNumber === '' && ! $order->tracking_number) {
            return back()->withInput()->with('error', 'Nomor resi wajib diisi saat mengubah status pesanan menjadi Dikirim.');
        }

        if ($order->status === Order::STATUS_CANCELLED && $newStatus !== Order::STATUS_CANCELLED) {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
        }

        DB::transaction(function () use ($order, $newStatus, $trackingNumber, $validated) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            $wasCancelled = $lockedOrder->status === Order::STATUS_CANCELLED;

            if ($newStatus === Order::STATUS_CANCELLED && ! $wasCancelled) {
                foreach ($lockedOrder->items as $item) {
                    Book::where('id', $item->book_id)->increment('stock', $item->quantity);
                }
                if ($lockedOrder->promo_id) {
                    Promo::where('id', $lockedOrder->promo_id)
                        ->where('used_count', '>', 0)
                        ->decrement('used_count');
                }
            }

            $updates = [
                'status' => $newStatus,
                'admin_notes' => $validated['admin_notes'] ?? $lockedOrder->admin_notes,
            ];

            if ($trackingNumber !== '') {
                $updates['tracking_number'] = $trackingNumber;
            }

            if ($newStatus === Order::STATUS_PROCESSING && ! $lockedOrder->verified_at) {
                $updates['verified_at'] = now();
            }

            if ($newStatus === Order::STATUS_SHIPPED) {
                $updates['verified_at'] = $lockedOrder->verified_at ?? now();
                $updates['shipped_at'] = $lockedOrder->shipped_at ?? now();
            }

            if ($newStatus === Order::STATUS_COMPLETED) {
                $updates['verified_at'] = $lockedOrder->verified_at ?? now();
                $updates['shipped_at'] = $lockedOrder->shipped_at ?? now();
                $updates['completed_at'] = now();
            }

            $lockedOrder->update($updates);
        });

        $label = Order::statusLabels()[$newStatus] ?? $newStatus;

        return back()->with('success', "Status pesanan {$order->order_number} berhasil diperbarui menjadi \"{$label}\".");
    }
}
