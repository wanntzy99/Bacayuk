@extends('layouts.app')

@section('title', 'BacaYuk — Katalog Buku Lokal Pilihan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    {{-- Hero Banner (shown on unfiltered home view) --}}
    @if(!$search && !$categorySlug && !$publisherSlug && request('page', 1) == 1)
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white p-8 sm:p-10 shadow-md">
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-emerald-100 text-xs font-semibold tracking-wide">
                    Toko Buku Online Lokal
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Temukan Bacaan Terbaik dari Penerbit Pilihan Indonesia
                </h1>
                <p class="text-emerald-100/90 text-sm sm:text-base leading-relaxed">
                    Filter kategori & penerbit dengan akurat, cek estimasi ongkos kirim secara transparan, bayar via transfer bank, dan pantau nomor resi pesananmu hingga tiba di rumah.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="#katalog" class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-bold text-sm transition shadow-sm">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ route('orders.track') }}" class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm transition border border-white/20">
                        Lacak Nomor Resi
                    </a>
                </div>
            </div>

            @if($activePromos->isNotEmpty())
                <div class="relative z-10 mt-8 pt-6 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($activePromos as $promo)
                        <div class="rounded-2xl bg-white/10 backdrop-blur px-4 py-3 border border-white/15 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-amber-300 tracking-wider">{{ $promo->code }}</p>
                                <p class="text-xs text-emerald-50 truncate">{{ $promo->name }}</p>
                            </div>
                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $promo->code }}'); this.innerText='Disalin!'; setTimeout(() => this.innerText='Salin', 1500);"
                                class="shrink-0 text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-white transition">
                                Salin
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- Mobile Search --}}
    <form action="{{ route('books.index') }}" method="GET" class="md:hidden">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul buku, penulis, atau ISBN..."
            class="w-full px-4 py-2.5 text-sm bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600">
    </form>

    {{-- Catalog Layout: Sidebar Filter + Grid --}}
    <div id="katalog" class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        {{-- Sidebar Filter --}}
        <aside class="lg:col-span-1 bg-white rounded-2xl border border-stone-200 p-5 shadow-xs space-y-6 lg:sticky lg:top-22">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-stone-900 text-base">Filter Katalog</h2>
                @if($search || $categorySlug || $publisherSlug || request('in_stock'))
                    <a href="{{ route('books.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">Reset</a>
                @endif
            </div>

            <form action="{{ route('books.index') }}" method="GET" class="space-y-5">
                @if($search)
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                @if($sort)
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif

                {{-- Category Filter --}}
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2.5">Kategori</h3>
                    <div class="space-y-1.5 max-h-56 overflow-y-auto pr-1">
                        <label class="flex items-center justify-between text-sm py-1 px-2 rounded-lg cursor-pointer hover:bg-stone-50 {{ !$categorySlug ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-700' }}">
                            <span class="flex items-center gap-2">
                                <input type="radio" name="category" value="" onchange="this.form.submit()" {{ !$categorySlug ? 'checked' : '' }} class="text-emerald-700 focus:ring-emerald-600">
                                <span>Semua Kategori</span>
                            </span>
                        </label>
                        @foreach($categories as $category)
                            <label class="flex items-center justify-between text-sm py-1 px-2 rounded-lg cursor-pointer hover:bg-stone-50 {{ $categorySlug === $category->slug ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-700' }}">
                                <span class="flex items-center gap-2 min-w-0">
                                    <input type="radio" name="category" value="{{ $category->slug }}" onchange="this.form.submit()" {{ $categorySlug === $category->slug ? 'checked' : '' }} class="text-emerald-700 focus:ring-emerald-600">
                                    <span class="truncate">{{ $category->name }}</span>
                                </span>
                                <span class="text-xs text-stone-400 ml-2">{{ $category->books_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Publisher Filter --}}
                <div class="pt-4 border-t border-stone-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2.5">Penerbit</h3>
                    <div class="space-y-1.5 max-h-56 overflow-y-auto pr-1">
                        <label class="flex items-center justify-between text-sm py-1 px-2 rounded-lg cursor-pointer hover:bg-stone-50 {{ !$publisherSlug ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-700' }}">
                            <span class="flex items-center gap-2">
                                <input type="radio" name="publisher" value="" onchange="this.form.submit()" {{ !$publisherSlug ? 'checked' : '' }} class="text-emerald-700 focus:ring-emerald-600">
                                <span>Semua Penerbit</span>
                            </span>
                        </label>
                        @foreach($publishers as $publisher)
                            <label class="flex items-center justify-between text-sm py-1 px-2 rounded-lg cursor-pointer hover:bg-stone-50 {{ $publisherSlug === $publisher->slug ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-stone-700' }}">
                                <span class="flex items-center gap-2 min-w-0">
                                    <input type="radio" name="publisher" value="{{ $publisher->slug }}" onchange="this.form.submit()" {{ $publisherSlug === $publisher->slug ? 'checked' : '' }} class="text-emerald-700 focus:ring-emerald-600">
                                    <span class="truncate">{{ $publisher->name }}</span>
                                </span>
                                <span class="text-xs text-stone-400 ml-2">{{ $publisher->books_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Stock Filter --}}
                <div class="pt-4 border-t border-stone-100">
                    <label class="flex items-center gap-2 text-sm text-stone-700 cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" onchange="this.form.submit()" {{ request()->boolean('in_stock') ? 'checked' : '' }} class="rounded text-emerald-700 focus:ring-emerald-600">
                        <span>Hanya stok tersedia</span>
                    </label>
                </div>
            </form>
        </aside>

        {{-- Main Book Grid --}}
        <section class="lg:col-span-3 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white rounded-2xl border border-stone-200 px-5 py-3.5 shadow-xs">
                <div class="text-sm text-stone-600">
                    Menampilkan <span class="font-bold text-stone-900">{{ $books->total() }}</span> buku
                    @if($search)
                        untuk pencarian "<span class="font-semibold text-emerald-700">{{ $search }}</span>"
                    @endif
                </div>

                <form action="{{ route('books.index') }}" method="GET" class="flex items-center gap-2">
                    @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                    @if($categorySlug)<input type="hidden" name="category" value="{{ $categorySlug }}">@endif
                    @if($publisherSlug)<input type="hidden" name="publisher" value="{{ $publisherSlug }}">@endif
                    @if(request()->boolean('in_stock'))<input type="hidden" name="in_stock" value="1">@endif

                    <label for="sort" class="text-xs font-medium text-stone-500">Urutkan:</label>
                    <select id="sort" name="sort" onchange="this.form.submit()" class="text-sm rounded-xl border border-stone-300 bg-stone-50 px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Pilihan & Terbaru</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                    </select>
                </form>
            </div>

            @if($books->isEmpty())
                <div class="bg-white rounded-2xl border border-stone-200 p-12 text-center space-y-3">
                    <p class="text-lg font-bold text-stone-800">Tidak ada buku yang cocok</p>
                    <p class="text-sm text-stone-500">Coba ubah kata kunci pencarian atau reset filter kategori dan penerbit.</p>
                    <a href="{{ route('books.index') }}" class="inline-block px-4 py-2 rounded-xl bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition">
                        Tampilkan Semua Buku
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($books as $book)
                        <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs hover:shadow-md hover:border-emerald-300 transition flex flex-col">
                            <a href="{{ route('books.show', $book->slug) }}" class="relative block aspect-[3/4] bg-stone-100 overflow-hidden group">
                                @if($book->cover_url)
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-103 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-emerald-900 text-white p-6 text-center font-serif font-bold text-lg">
                                        {{ $book->title }}
                                    </div>
                                @endif

                                @if($book->discount_percent > 0)
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-rose-600 text-white text-xs font-bold shadow-sm">
                                        -{{ $book->discount_percent }}%
                                    </span>
                                @endif

                                @if($book->stock <= 0)
                                    <div class="absolute inset-0 bg-stone-900/55 flex items-center justify-center">
                                        <span class="px-3 py-1.5 rounded-full bg-white text-stone-900 text-xs font-bold">Stok Habis</span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 text-[11px] font-semibold">
                                        <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md truncate">{{ $book->category->name }}</span>
                                        <span class="text-stone-400 truncate">{{ $book->publisher->name }}</span>
                                    </div>

                                    <h3 class="font-bold text-stone-900 text-base leading-snug line-clamp-2">
                                        <a href="{{ route('books.show', $book->slug) }}" class="hover:text-emerald-700 transition">
                                            {{ $book->title }}
                                        </a>
                                    </h3>

                                    <p class="text-xs text-stone-500 truncate">{{ $book->author }}</p>

                                    @if($book->reviews_count > 0)
                                        <div class="flex items-center gap-1 text-xs text-amber-500 font-semibold">
                                            <span>&#9733; {{ number_format($book->reviews_avg_rating, 1) }}</span>
                                            <span class="text-stone-400 font-normal">({{ $book->reviews_count }} ulasan)</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-stone-100 space-y-3">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <div>
                                            <span class="text-lg font-extrabold text-stone-900">
                                                Rp {{ number_format($book->effective_price, 0, ',', '.') }}
                                            </span>
                                            @if($book->discount_percent > 0)
                                                <span class="text-xs text-stone-400 line-through block">
                                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs {{ $book->stock > 0 ? 'text-stone-500' : 'text-rose-600 font-semibold' }}">
                                            Stok: {{ $book->stock }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('books.show', $book->slug) }}" class="flex-1 text-center py-2 px-3 rounded-xl border border-stone-300 text-stone-700 hover:bg-stone-50 text-xs font-semibold transition">
                                            Detail
                                        </a>
                                        @if($book->stock > 0 && (!auth()->check() || auth()->user()->isCustomer()))
                                            <form action="{{ route('cart.add', $book) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                                                    + Keranjang
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $books->links() }}
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
