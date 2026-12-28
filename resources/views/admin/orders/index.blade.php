@extends('layouts.admin')

@section('title', 'Kelola Pesanan — BacaYuk')
@section('header', 'Manajemen Pesanan & Verifikasi Pembayaran')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 p-4 shadow-xs space-y-3">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari No. Pesanan, Resi, atau Penerima..."
            class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm w-full sm:w-72">
        <select name="status" class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
            <option value="">Semua Status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-semibold">Cari</button>
    </form>

    <div class="flex flex-wrap gap-2 pt-1">
        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1 rounded-full text-xs font-semibold border {{ !$status ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-stone-50 text-stone-600 border-stone-200' }}">Semua</a>
        @foreach($statuses as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="px-3 py-1 rounded-full text-xs font-semibold border {{ $status === $key ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-stone-50 text-stone-600 border-stone-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Pesanan</th>
                    <th class="px-4 py-3">Pembeli</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3">Pengiriman &amp; Resi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-4 py-3">
                            <p class="font-bold text-stone-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-stone-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-stone-800">{{ $order->recipient_name }}</p>
                            <p class="text-xs text-stone-500">{{ $order->user->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-emerald-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-stone-500">Bank {{ $order->bank_name ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-semibold text-stone-800">{{ $order->shipping_courier }}</p>
                            @if($order->tracking_number)
                                <code class="text-purple-700 font-bold">{{ $order->tracking_number }}</code>
                            @else
                                <span class="text-stone-400">Belum ada resi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order->order_number) }}" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                                Detail &amp; Proses
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-stone-400">Tidak ada pesanan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-stone-100">{{ $orders->links() }}</div>
</div>
@endsection
