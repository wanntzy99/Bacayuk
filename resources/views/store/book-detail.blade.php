@extends('layouts.app')

@section('title', $book->title . ' — BacaYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-stone-500 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="hover:text-emerald-700">{{ $book->category->name }}</a>
        <span>/</span>
        <span class="text-stone-800 font-medium truncate">{{ $book->title }}</span>
    </nav>

    {{-- Book Detail Card --}}
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8">
        {{-- Cover --}}
        <div class="md:col-span-4 lg:col-span-4">
            <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-stone-100 border border-stone-200 shadow-sm">
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-emerald-900 text-white p-8 text-center font-serif font-bold text-2xl">
                        {{ $book->title }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Info & Purchase --}}
        <div class="md:col-span-8 lg:col-span-8 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold hover:bg-emerald-100 transition">
                        {{ $book->category->name }}
                    </a>
                    <a href="{{ route('books.index', ['publisher' => $book->publisher->slug]) }}" class="px-3 py-1 rounded-full bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition">
                        Penerbit: {{ $book->publisher->name }}
                    </a>
                    @if($reviewCount > 0)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                            &#9733; {{ $avgRating }} ({{ $reviewCount }} ulasan)
                        </span>
                    @endif
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">{{ $book->title }}</h1>
                    <p class="text-base text-stone-600 mt-1">oleh <span class="font-semibold text-stone-800">{{ $book->author }}</span></p>
                </div>

                <div class="flex items-baseline gap-3 pt-1">
                    <span class="text-3xl font-extrabold text-emerald-800">
                        Rp {{ number_format($book->effective_price, 0, ',', '.') }}
                    </span>
                    @if($book->discount_percent > 0)
                        <span class="text-base text-stone-400 line-through">
                            Rp {{ number_format($book->price, 0, ',', '.') }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-xs font-bold">
                            Hemat {{ $book->discount_percent }}%
                        </span>
                    @endif
                </div>

                <div class="prose prose-stone max-w-none text-sm text-stone-700 leading-relaxed">
                    <p>{{ $book->description }}</p>
                </div>

                {{-- Metadata Table --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="rounded-xl bg-stone-50 border border-stone-200 p-3">
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 block">Stok</span>
                        <span class="text-sm font-bold {{ $book->stock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $book->stock > 0 ? $book->stock . ' eksemplar' : 'Habis' }}
                        </span>
                    </div>
                    <div class="rounded-xl bg-stone-50 border border-stone-200 p-3">
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 block">Berat</span>
                        <span class="text-sm font-bold text-stone-800">{{ $book->weight_grams }} gram</span>
                    </div>
                    <div class="rounded-xl bg-stone-50 border border-stone-200 p-3">
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 block">Halaman</span>
                        <span class="text-sm font-bold text-stone-800">{{ $book->pages ? $book->pages . ' hal' : '-' }}</span>
                    </div>
                    <div class="rounded-xl bg-stone-50 border border-stone-200 p-3">
                        <span class="text-[11px] uppercase tracking-wider text-stone-400 block">Tahun / ISBN</span>
                        <span class="text-xs font-bold text-stone-800 block">{{ $book->published_year ?? '-' }}</span>
                        <span class="text-[11px] text-stone-500">{{ $book->isbn ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Add to Cart Actions --}}
            @if(!auth()->check() || auth()->user()->isCustomer())
                <div class="pt-4 border-t border-stone-100">
                    @if($book->stock > 0)
                        <form action="{{ route('cart.add', $book) }}" method="POST" class="flex flex-wrap items-center gap-3">
                            @csrf
                            <div class="flex items-center border border-stone-300 rounded-xl overflow-hidden bg-white">
                                <label for="qty" class="px-3 text-xs font-semibold text-stone-500">Jumlah</label>
                                <input id="qty" type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}"
                                    class="w-16 py-2.5 px-2 text-center text-sm font-bold text-stone-900 border-l border-stone-200 focus:outline-none">
                            </div>
                            <button type="submit" class="flex-1 sm:flex-none px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition shadow-xs">
                                + Tambah ke Keranjang
                            </button>
                            <button type="submit" name="buy_now" value="1" class="flex-1 sm:flex-none px-6 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-bold text-sm transition">
                                Beli Langsung
                            </button>
                        </form>
                    @else
                        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-medium">
                            Maaf, stok buku ini sedang habis. Silakan cek buku lain di katalog.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Book Reviews Section --}}
    <section id="ulasan" class="bg-white rounded-3xl border border-stone-200 shadow-xs p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-stone-100">
            <div>
                <h2 class="text-xl font-bold text-stone-900">Ulasan Pembaca</h2>
                <p class="text-sm text-stone-500">Ulasan terverifikasi dari pembeli yang telah memesan buku ini.</p>
            </div>
            <div class="flex items-center gap-2 bg-amber-50 border border-amber-200 px-4 py-2 rounded-xl">
                <span class="text-xl text-amber-500">&#9733;</span>
                <span class="text-lg font-extrabold text-stone-900">{{ $reviewCount > 0 ? $avgRating : '0.0' }}</span>
                <span class="text-xs text-stone-500">/ 5.0 ({{ $reviewCount }} ulasan)</span>
            </div>
        </div>

        @if($canReview)
            <form action="{{ route('reviews.store', $book) }}" method="POST" class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-5 space-y-3">
                @csrf
                <h3 class="text-sm font-bold text-emerald-900">
                    {{ $userReview ? 'Perbarui Ulasan Anda' : 'Beri Ulasan Buku Ini' }}
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Rating</label>
                        <select name="rating" required class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ (old('rating', $userReview?->rating ?? 5) == $r) ? 'selected' : '' }}>
                                    {{ $r }} Bintang {{ str_repeat('★', $r) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Komentar Ulasan</label>
                        <textarea name="comment" rows="2" required placeholder="Bagikan pendapat Anda tentang kualitas cetakan, isi buku, dan pengemasan..."
                            class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">{{ old('comment', $userReview?->comment) }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                        {{ $userReview ? 'Simpan Perubahan Ulasan' : 'Kirim Ulasan' }}
                    </button>
                </div>
            </form>
        @endif

        @if($book->reviews->isEmpty())
            <p class="text-sm text-stone-500 py-4">Belum ada ulasan untuk buku ini. Jadilah pembeli pertama yang mengulas setelah pesanan dikirim!</p>
        @else
            <div class="divide-y divide-stone-100">
                @foreach($book->reviews as $review)
                    <div class="py-4 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-stone-200 text-stone-700 font-bold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                </span>
                                <span class="text-sm font-bold text-stone-900">{{ $review->user->name }}</span>
                                <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">Pembeli Terverifikasi</span>
                            </div>
                            <span class="text-xs text-stone-400">{{ $review->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="text-amber-500 text-sm">
                            {{ str_repeat('★', $review->rating) }}<span class="text-stone-300">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </div>
                        <p class="text-sm text-stone-700 leading-relaxed">{{ $review->comment }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Related Books --}}
    @if($relatedBooks->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-stone-900">Buku Serupa di {{ $book->category->name }}</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($relatedBooks as $rel)
                    <a href="{{ route('books.show', $rel->slug) }}" class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-md transition flex flex-col">
                        <div class="aspect-[3/4] bg-stone-100">
                            @if($rel->cover_url)
                                <img src="{{ $rel->cover_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-3.5 space-y-1">
                            <h3 class="font-bold text-sm text-stone-900 line-clamp-2">{{ $rel->title }}</h3>
                            <p class="text-xs text-stone-500 truncate">{{ $rel->author }}</p>
                            <p class="text-sm font-extrabold text-emerald-700 pt-1">Rp {{ number_format($rel->effective_price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
