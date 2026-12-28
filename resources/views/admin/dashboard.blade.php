@extends('layouts.admin')

@section('title', 'Dashboard Admin — BacaYuk')
@section('header', 'Ringkasan Toko BacaYuk')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Pendapatan Terverifikasi</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-400 mt-1">Dari {{ $totalOrders }} total pesanan</p>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Perlu Verifikasi Bayar</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $awaitingVerificationCount }}</p>
        <a href="{{ route('admin.orders.index', ['status' => 'awaiting_verification']) }}" class="text-xs font-semibold text-emerald-700 hover:underline mt-1 inline-block">
            Periksa Pesanan &rarr;
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Siap Dikirim (Diproses)</p>
        <p class="text-2xl font-extrabold text-indigo-700 mt-1">{{ $processingCount }}</p>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="text-xs font-semibold text-emerald-700 hover:underline mt-1 inline-block">
            Input Resi &rarr;
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Katalog &amp; Promo</p>
        <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $totalBooks }} Buku</p>
        <p class="text-xs text-stone-400 mt-1">{{ $categoriesCount }} kategori &middot; {{ $publishersCount }} penerbit &middot; {{ $activePromosCount }} promo</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Recent Orders --}}
    <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
            <h2 class="font-bold text-stone-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">No. Pesanan</th>
                        <th class="px-5 py-3">Pembeli</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3 font-semibold text-stone-900">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-stone-600">{{ $order->recipient_name }}</td>
                            <td class="px-5 py-3 font-bold text-stone-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order->order_number) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-stone-400">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Low Stock Books --}}
    <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
            <h2 class="font-bold text-stone-900">Stok Menipis (&le; 10)</h2>
            <a href="{{ route('admin.books.create') }}" class="text-xs font-semibold text-emerald-700 hover:underline">+ Tambah Buku</a>
        </div>
        <div class="divide-y divide-stone-100">
            @forelse($lowStockBooks as $book)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('admin.books.edit', $book) }}" class="text-sm font-semibold text-stone-900 hover:text-emerald-700 truncate block">
                            {{ $book->title }}
                        </a>
                        <span class="text-xs text-stone-400">{{ $book->category->name }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $book->stock <= 3 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $book->stock }} eks
                    </span>
                </div>
            @empty
                <p class="p-5 text-sm text-stone-400">Semua stok buku aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
