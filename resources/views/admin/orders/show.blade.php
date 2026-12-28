@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_number . ' — BacaYuk')
@section('header', 'Kelola Pesanan ' . $order->order_number)

@section('content')
<div class="flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">&larr; Kembali ke Daftar Pesanan</a>
    <span class="px-3.5 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
        {{ $order->status_label }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Left: Order Items & Payment Confirmation Info --}}
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
            <h2 class="font-bold text-stone-900">Item Pesanan</h2>
            <div class="divide-y divide-stone-100">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-bold text-stone-900">{{ $item->book_title }}</p>
                            <p class="text-xs text-stone-500">{{ $item->book_author }} &middot; {{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-bold text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-stone-100 space-y-1.5 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Ongkos Kirim ({{ $order->shipping_courier }})</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Promo ({{ $order->promo_code }})</span>
                        <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-2 border-t border-stone-200 font-extrabold text-base text-stone-900">
                    <span>Total Pembayaran</span>
                    <span class="text-emerald-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-3 text-sm">
            <h2 class="font-bold text-stone-900">Informasi Pengiriman &amp; Pembeli</h2>
            <p><strong>Akun:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p><strong>Penerima:</strong> {{ $order->recipient_name }} &middot; {{ $order->recipient_phone }}</p>
            <p><strong>Alamat:</strong> {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }} ({{ $order->shipping_zone }})</p>
            @if($order->notes)
                <p class="bg-stone-50 p-3 rounded-xl border border-stone-200 text-stone-700"><strong>Catatan Pembeli:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Right: Verification & Status Update --}}
    <div class="lg:col-span-5 space-y-6">
        {{-- Payment Verification Box --}}
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
            <h2 class="font-bold text-stone-900">Detail Transfer &amp; Verifikasi</h2>

            <div class="text-sm space-y-1.5 bg-stone-50 rounded-xl p-4 border border-stone-200">
                <p><span class="text-stone-500">Bank Tujuan:</span> <strong>{{ $order->bank_name ?? '-' }}</strong></p>
                <p><span class="text-stone-500">Bank Pengirim:</span> <strong>{{ $order->sender_bank ?? 'Belum diisi' }}</strong></p>
                <p><span class="text-stone-500">Nama Pengirim:</span> <strong>{{ $order->sender_account_name ?? 'Belum diisi' }}</strong></p>
                <p><span class="text-stone-500">Waktu Konfirmasi:</span> <strong>{{ $order->payment_confirmed_at?->format('d M Y, H:i') ?? 'Belum dikonfirmasi' }}</strong></p>
            </div>

            @if($order->payment_proof_url)
                <div class="space-y-2">
                    <p class="text-xs font-semibold text-stone-500 uppercase">Bukti Transfer Terlampir</p>
                    <a href="{{ $order->payment_proof_url }}" target="_blank" class="block rounded-xl overflow-hidden border border-stone-200 hover:opacity-90 transition">
                        @if(Str::endsWith(strtolower($order->payment_proof), '.pdf'))
                            <div class="p-4 bg-stone-50 text-emerald-700 font-semibold text-sm text-center">Buka Dokumen PDF Bukti Transfer &rarr;</div>
                        @else
                            <img src="{{ $order->payment_proof_url }}" alt="Bukti Transfer" class="w-full max-h-60 object-contain bg-stone-100">
                        @endif
                    </a>
                </div>
            @endif

            @if(in_array($order->status, ['pending_payment', 'awaiting_verification']))
                <form action="{{ route('admin.orders.verify-payment', $order->order_number) }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
                        ✓ Verifikasi Pembayaran (Ubah ke Diproses)
                    </button>
                </form>
            @endif
        </div>

        {{-- Update Status & Resi --}}
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
            <h2 class="font-bold text-stone-900">Perbarui Status &amp; Nomor Resi</h2>
            <form action="{{ route('admin.orders.update-status', $order->order_number) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Status Pesanan</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $order->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor Resi Pengiriman (Wajib saat status Dikirim)</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNEBY8829104499"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Catatan Admin (Opsional)</label>
                    <textarea name="admin_notes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-sm transition">
                    Simpan Pembaruan Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
