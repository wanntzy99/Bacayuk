@extends('layouts.app')

@section('title', 'Pesanan Saya — BacaYuk')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Pesanan Saya</h1>
            <p class="text-sm text-stone-500">Pantau status pembayaran, verifikasi admin, nomor resi, dan beri ulasan buku.</p>
        </div>
        <a href="{{ route('orders.track') }}" class="px-4 py-2 rounded-xl border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-700 transition">
            Lacak Nomor Resi
        </a>
    </div>

    {{-- Status Tabs --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('orders.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ !$status ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
            Semua
        </a>
        @foreach($statuses as $key => $label)
            <a href="{{ route('orders.index', ['status' => $key]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $key ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center space-y-3">
            <p class="font-bold text-stone-800">Belum ada pesanan</p>
            <p class="text-sm text-stone-500">Anda belum memiliki transaksi pada status ini.</p>
            <a href="{{ route('books.index') }}" class="inline-block px-4 py-2 rounded-xl bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-stone-100">
                        <div class="flex flex-wrap items-center gap-3 text-sm">
                            <span class="font-bold text-stone-900">{{ $order->order_number }}</span>
                            <span class="text-xs text-stone-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <div class="text-sm font-extrabold text-emerald-800">
                            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 text-sm">
                            <p class="text-stone-700 font-medium">
                                {{ $order->items->count() }} judul buku ({{ $order->items->sum('quantity') }} eks) &middot; Kurir: {{ $order->shipping_courier }}
                            </p>
                            @if($order->tracking_number)
                                <p class="text-xs text-purple-700 font-semibold">
                                    No. Resi: <code class="bg-purple-50 px-2 py-0.5 rounded border border-purple-200">{{ $order->tracking_number }}</code>
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('orders.show', $order->order_number) }}" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                                {{ $order->status === 'pending_payment' ? 'Bayar & Konfirmasi' : 'Lihat Detail' }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
