@extends('layouts.app')

@section('title', 'Lacak Pesanan & Resi — BacaYuk')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="text-center space-y-2">
        <h1 class="text-3xl font-extrabold text-stone-900">Lacak Pesanan &amp; Nomor Resi</h1>
        <p class="text-sm text-stone-500">Masukkan Nomor Pesanan (contoh: <code class="bg-stone-200 px-1.5 py-0.5 rounded">BY-20261201-1001</code>) atau Nomor Resi (contoh: <code class="bg-stone-200 px-1.5 py-0.5 rounded">JNEBY8829104421</code>).</p>
    </div>

    <form action="{{ route('orders.track') }}" method="GET" class="bg-white rounded-2xl border border-stone-200 p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="code" value="{{ $code }}" placeholder="Masukkan No. Pesanan atau No. Resi..." required
            class="flex-1 px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
        <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
            Lacak Sekarang
        </button>
    </form>

    @if($notFound)
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-6 text-center text-sm text-rose-800">
            Pesanan atau nomor resi "<strong>{{ $code }}</strong>" tidak ditemukan. Pastikan penulisan sudah benar.
        </div>
    @endif

    @if($order)
        <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-stone-100">
                <div>
                    <p class="text-xs text-stone-400">Nomor Pesanan</p>
                    <h2 class="text-xl font-extrabold text-stone-900">{{ $order->order_number }}</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="rounded-xl bg-stone-50 border border-stone-200 p-3.5">
                    <span class="text-xs text-stone-400 block">Kurir &amp; Tujuan</span>
                    <span class="font-bold text-stone-900">{{ $order->shipping_courier }}</span>
                    <span class="text-xs text-stone-600 block">{{ $order->shipping_city }} ({{ $order->shipping_zone }})</span>
                </div>
                <div class="rounded-xl bg-stone-50 border border-stone-200 p-3.5">
                    <span class="text-xs text-stone-400 block">Nomor Resi</span>
                    @if($order->tracking_number)
                        <span class="font-mono font-bold text-purple-800">{{ $order->tracking_number }}</span>
                    @else
                        <span class="text-xs text-stone-500">Belum diterbitkan</span>
                    @endif
                </div>
                <div class="rounded-xl bg-stone-50 border border-stone-200 p-3.5">
                    <span class="text-xs text-stone-400 block">Tanggal Pesan</span>
                    <span class="font-bold text-stone-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            {{-- Timeline --}}
            <div class="space-y-3 pt-2">
                <h3 class="text-sm font-bold text-stone-900">Riwayat Status Pesanan</h3>
                <ol class="relative border-l-2 border-emerald-200 ml-3 space-y-4 text-sm">
                    <li class="pl-5 relative">
                        <span class="w-3 h-3 rounded-full bg-emerald-600 absolute -left-[7px] top-1.5"></span>
                        <p class="font-bold text-stone-900">Pesanan Dibuat</p>
                        <p class="text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </li>
                    @if($order->payment_confirmed_at)
                        <li class="pl-5 relative">
                            <span class="w-3 h-3 rounded-full bg-emerald-600 absolute -left-[7px] top-1.5"></span>
                            <p class="font-bold text-stone-900">Pembayaran Dikonfirmasi Pembeli</p>
                            <p class="text-xs text-stone-500">{{ $order->payment_confirmed_at->format('d M Y, H:i') }} WIB</p>
                        </li>
                    @endif
                    @if($order->verified_at)
                        <li class="pl-5 relative">
                            <span class="w-3 h-3 rounded-full bg-emerald-600 absolute -left-[7px] top-1.5"></span>
                            <p class="font-bold text-stone-900">Pembayaran Diverifikasi &amp; Pesanan Diproses</p>
                            <p class="text-xs text-stone-500">{{ $order->verified_at->format('d M Y, H:i') }} WIB</p>
                        </li>
                    @endif
                    @if($order->shipped_at)
                        <li class="pl-5 relative">
                            <span class="w-3 h-3 rounded-full bg-purple-600 absolute -left-[7px] top-1.5"></span>
                            <p class="font-bold text-stone-900">Paket Dikirim ({{ $order->shipping_courier }})</p>
                            <p class="text-xs text-stone-500">{{ $order->shipped_at->format('d M Y, H:i') }} WIB &middot; Resi: {{ $order->tracking_number }}</p>
                        </li>
                    @endif
                    @if($order->completed_at)
                        <li class="pl-5 relative">
                            <span class="w-3 h-3 rounded-full bg-emerald-700 absolute -left-[7px] top-1.5"></span>
                            <p class="font-bold text-emerald-800">Pesanan Selesai</p>
                            <p class="text-xs text-stone-500">{{ $order->completed_at->format('d M Y, H:i') }} WIB</p>
                        </li>
                    @endif
                </ol>
            </div>

            <div class="pt-4 border-t border-stone-100">
                <h3 class="text-sm font-bold text-stone-900 mb-2">Buku dalam Paket ({{ $order->items->sum('quantity') }} eksemplar)</h3>
                <ul class="space-y-1.5 text-sm text-stone-700">
                    @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->book_title }} <span class="text-stone-400">(&times;{{ $item->quantity }})</span></span>
                            <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            @auth
                @if(auth()->id() === $order->user_id)
                    <div class="pt-2 flex justify-end">
                        <a href="{{ route('orders.show', $order->order_number) }}" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                            Kelola Pesanan &amp; Beri Ulasan &rarr;
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    @endif
</div>
@endsection
