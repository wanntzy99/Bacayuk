@extends('layouts.app')

@section('title', 'Keranjang Belanja — BacaYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Keranjang Belanja</h1>
            <p class="text-sm text-stone-500">Periksa daftar buku dan jumlah pesanan Anda sebelum checkout.</p>
        </div>
        <a href="{{ route('books.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Lanjut Belanja</a>
    </div>

    @if($items->isEmpty())
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-stone-100 text-stone-400 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-stone-900">Keranjang Anda masih kosong</h2>
            <p class="text-sm text-stone-500 max-w-md mx-auto">Yuk jelajahi katalog BacaYuk dan temukan buku bacaan favorit Anda hari ini.</p>
            <a href="{{ route('books.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
                Lihat Katalog Buku
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Cart Items --}}
            <div class="lg:col-span-8 space-y-4">
                @foreach($items as $line)
                    <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between shadow-xs">
                        <div class="flex items-center gap-4 min-w-0">
                            <a href="{{ route('books.show', $line->book->slug) }}" class="w-16 h-22 rounded-xl overflow-hidden bg-stone-100 border border-stone-200 shrink-0">
                                @if($line->book->cover_url)
                                    <img src="{{ $line->book->cover_url }}" alt="{{ $line->book->title }}" class="w-full h-full object-cover">
                                @endif
                            </a>
                            <div class="min-w-0 space-y-1">
                                <a href="{{ route('books.show', $line->book->slug) }}" class="font-bold text-stone-900 hover:text-emerald-700 line-clamp-1">
                                    {{ $line->book->title }}
                                </a>
                                <p class="text-xs text-stone-500">{{ $line->book->author }} &middot; {{ $line->book->weight_grams }}g/eks</p>
                                <p class="text-sm font-bold text-emerald-700">
                                    Rp {{ number_format($line->unit_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 self-end sm:self-center">
                            <form action="{{ route('cart.update', $line->book) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $line->quantity }}" min="1" max="{{ $line->book->stock }}"
                                    class="w-16 px-2 py-1.5 text-center text-sm font-bold rounded-xl border border-stone-300">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold transition">
                                    Ubah
                                </button>
                            </form>

                            <div class="text-right min-w-[100px]">
                                <span class="text-xs text-stone-400 block">Subtotal</span>
                                <span class="font-extrabold text-stone-900 text-sm">
                                    Rp {{ number_format($line->subtotal, 0, ',', '.') }}
                                </span>
                            </div>

                            <form action="{{ route('cart.remove', $line->book) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus" class="p-2 rounded-xl text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <aside class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
                <h2 class="text-lg font-bold text-stone-900">Ringkasan Belanja</h2>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Total Buku ({{ $totalQuantity }} eks)</span>
                        <span class="font-semibold text-stone-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Estimasi Berat Paket</span>
                        <span class="font-semibold text-stone-900">{{ number_format($totalWeight / 1000, 2, ',', '.') }} kg</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Simulasi Ongkir Mulai Dari</span>
                        <span class="font-semibold text-stone-900">Rp {{ number_format($estimatedShipping, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    @auth
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-xs">
                            Lanjut ke Checkout &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-xs">
                            Masuk untuk Checkout
                        </a>
                        <p class="text-xs text-stone-500 text-center mt-2">Item keranjang Anda tetap tersimpan saat login atau daftar.</p>
                    @endauth
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
