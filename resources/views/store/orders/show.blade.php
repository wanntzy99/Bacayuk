@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — BacaYuk')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">&larr; Kembali ke Pesanan Saya</a>
            <h1 class="text-2xl font-extrabold text-stone-900 mt-1">Detail Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-stone-500">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
            {{ $order->status_label }}
        </span>
    </div>

    {{-- Progress Timeline --}}
    @if($order->status !== 'cancelled')
        @php
            $steps = [
                'pending_payment' => 'Menunggu Pembayaran',
                'awaiting_verification' => 'Menunggu Verifikasi',
                'processing' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
            ];
            $stepOrder = array_keys($steps);
            $currentIndex = array_search($order->status, $stepOrder, true);
        @endphp
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $stepOrder, true); @endphp
                    <div class="flex items-center gap-2 {{ $idx <= $currentIndex ? 'text-emerald-700 font-bold' : 'text-stone-400' }}">
                        <span class="w-6 h-6 rounded-full text-xs flex items-center justify-center shrink-0 {{ $idx <= $currentIndex ? 'bg-emerald-700 text-white' : 'bg-stone-200 text-stone-500' }}">
                            {{ $idx < $currentIndex ? '✓' : ($idx + 1) }}
                        </span>
                        <span class="text-xs leading-tight">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
            <strong>Pesanan Dibatalkan.</strong> {{ $order->admin_notes ? 'Catatan admin: ' . $order->admin_notes : '' }}
        </div>
    @endif

    {{-- Bank Transfer Simulation & Manual Confirmation --}}
    @if($order->status === 'pending_payment' && auth()->id() === $order->user_id)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-6 bg-amber-50/70 rounded-2xl border border-amber-200 p-6 space-y-4">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-amber-800 bg-amber-100 px-2.5 py-1 rounded-md">
                    Simulasi Pembayaran Transfer Bank
                </span>
                <h2 class="text-lg font-bold text-stone-900">Transfer ke Rekening Tujuan</h2>
                <div class="bg-white rounded-xl border border-amber-200 p-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Bank Tujuan</span>
                        <span class="font-bold text-stone-900">{{ $selectedBank['full_name'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-stone-500">Nomor Rekening</span>
                        <span class="font-mono font-bold text-stone-900">{{ $selectedBank['account_number'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Atas Nama</span>
                        <span class="font-semibold text-stone-800">{{ $selectedBank['account_holder'] }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-stone-100">
                        <span class="text-stone-700 font-semibold">Total Transfer</span>
                        <span class="text-lg font-extrabold text-emerald-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
                <p class="text-xs text-stone-600 leading-relaxed">
                    Setelah melakukan transfer sesuai nominal di atas, kirim konfirmasi manual di samping agar admin BacaYuk segera memverifikasi pembayaran Anda.
                </p>
            </div>

            <div class="lg:col-span-6 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-stone-900">Konfirmasi Pembayaran Manual</h2>
                    <button type="button" onclick="fillTransferDemo()" class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 transition">
                        Isi Simulasi
                    </button>
                </div>

                <form action="{{ route('orders.confirm-payment', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Bank Pengirim</label>
                        <input id="sender_bank" type="text" name="sender_bank" value="{{ old('sender_bank', $order->bank_name) }}" placeholder="Contoh: BCA / Mandiri / BRI" required
                            class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Pemilik Rekening Pengirim</label>
                        <input id="sender_account_name" type="text" name="sender_account_name" value="{{ old('sender_account_name', $order->recipient_name) }}" required
                            class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Upload Bukti Transfer (JPG/PNG/PDF, Opsional)</label>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf"
                            class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold hover:file:bg-emerald-100">
                    </div>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
                        Konfirmasi Sudah Transfer
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Tracking Info & Confirm Received --}}
    @if($order->tracking_number || $order->status === 'shipped')
        <div class="bg-purple-50 rounded-2xl border border-purple-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider text-purple-700">Informasi Pengiriman</p>
                <p class="text-sm text-stone-800">
                    Kurir: <strong>{{ $order->shipping_courier }}</strong> ({{ $order->shipping_zone }})
                    @if($order->tracking_number)
                        &middot; Nomor Resi: <code class="bg-white px-2.5 py-1 rounded-lg border border-purple-200 font-bold text-purple-900">{{ $order->tracking_number }}</code>
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if($order->tracking_number)
                    <a href="{{ route('orders.track', ['code' => $order->tracking_number]) }}" class="px-3.5 py-2 rounded-xl bg-white border border-purple-200 text-purple-800 text-xs font-semibold hover:bg-purple-100 transition">
                        Halaman Lacak Resi
                    </a>
                @endif
                @if($order->status === 'shipped' && auth()->id() === $order->user_id)
                    <form action="{{ route('orders.mark-received', $order->order_number) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                            Pesanan Diterima
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    {{-- Order Items & Shipping/Payment Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
            <h2 class="text-lg font-bold text-stone-900">Daftar Buku Dipesan</h2>

            <div class="divide-y divide-stone-100">
                @foreach($order->items as $item)
                    <div class="py-4 space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($item->book && $item->book->cover_url)
                                    <img src="{{ $item->book->cover_url }}" alt="{{ $item->book_title }}" class="w-12 h-16 rounded-lg object-cover border border-stone-200 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ $item->book ? route('books.show', $item->book->slug) : '#' }}" class="font-bold text-sm text-stone-900 hover:text-emerald-700">
                                        {{ $item->book_title }}
                                    </a>
                                    <p class="text-xs text-stone-500">{{ $item->book_author }}</p>
                                    <p class="text-xs text-stone-600 mt-0.5">{{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-sm text-stone-900 shrink-0">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Review Form when shipped or completed --}}
                        @if($order->canBeReviewed() && auth()->id() === $order->user_id && $item->book)
                            @php $review = $existingReviews->get($item->book_id); @endphp
                            <details class="rounded-xl bg-stone-50 border border-stone-200 p-3" {{ $review ? '' : 'open' }}>
                                <summary class="text-xs font-bold text-emerald-800 cursor-pointer">
                                    {{ $review ? 'Ulasan Terkirim (' . $review->rating . ' ★) — Klik untuk Ubah' : 'Beri Ulasan Buku Ini' }}
                                </summary>
                                <form action="{{ route('reviews.store', $item->book) }}" method="POST" class="mt-3 space-y-2.5">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                                        <select name="rating" class="rounded-lg border border-stone-300 bg-white px-2.5 py-1.5 text-xs">
                                            @for($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" {{ ($review?->rating ?? 5) == $r ? 'selected' : '' }}>{{ $r }} Bintang ★</option>
                                            @endfor
                                        </select>
                                        <input type="text" name="comment" value="{{ $review?->comment }}" required placeholder="Tulis ulasan Anda tentang buku ini..."
                                            class="sm:col-span-3 rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs">
                                    </div>
                                    <div class="flex justify-end">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">
                                            {{ $review ? 'Update Ulasan' : 'Kirim Ulasan' }}
                                        </button>
                                    </div>
                                </form>
                            </details>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-3 text-sm">
                <h2 class="text-base font-bold text-stone-900">Alamat Pengiriman</h2>
                <p class="font-semibold text-stone-800">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                <p class="text-stone-600">{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
                <p class="text-xs text-stone-500">Kurir: {{ $order->shipping_courier }} &middot; Zona: {{ $order->shipping_zone }}</p>
                @if($order->notes)
                    <p class="text-xs bg-stone-50 border border-stone-200 rounded-lg p-2.5 text-stone-600">Catatan: {{ $order->notes }}</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-2.5 text-sm">
                <h2 class="text-base font-bold text-stone-900 mb-2">Rincian Pembayaran</h2>
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal Buku</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Biaya Kirim</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Diskon ({{ $order->promo_code }})</span>
                        <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-3 border-t border-stone-200 font-extrabold text-base text-stone-900">
                    <span>Total Bayar</span>
                    <span class="text-emerald-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>

                @if($order->payment_confirmed_at)
                    <div class="pt-3 border-t border-stone-100 text-xs text-stone-500 space-y-1">
                        <p>Dikonfirmasi oleh <strong>{{ $order->sender_account_name }}</strong> ({{ $order->sender_bank }}) pada {{ $order->payment_confirmed_at->format('d M Y, H:i') }}</p>
                        @if($order->payment_proof_url)
                            <a href="{{ $order->payment_proof_url }}" target="_blank" class="inline-block text-emerald-700 font-semibold hover:underline">Lihat Bukti Transfer &rarr;</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillTransferDemo() {
    document.getElementById('sender_bank').value = '{{ $order->bank_name ?? "BCA" }}';
    document.getElementById('sender_account_name').value = '{{ $order->recipient_name }}';
}
</script>
@endpush
