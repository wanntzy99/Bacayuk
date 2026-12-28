@extends('layouts.admin')

@section('title', 'Etalase Toko — Admin BacaYuk')
@section('header', 'Etalase Toko (Tampilan Admin)')

@section('content')
    <form method="GET" class="flex gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul buku" class="flex-1 rounded-lg border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
        <button class="rounded-lg bg-emerald-700 text-white px-3.5 py-2.5 text-sm font-medium">Cari</button>
    </form>

    <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(200px,1fr))">
        @forelse($books as $book)
            <div class="rounded-xl bg-white border border-stone-200 p-4 flex flex-col gap-3 text-sm">
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:.5rem">
                @endif
                <div>
                    <p class="font-bold text-stone-900">{{ $book->title }}</p>
                    <p class="text-stone-500">{{ $book->author }} · {{ $book->category?->name }}</p>
                </div>
                <p class="font-bold text-emerald-700">Rp {{ number_format($book->effective_price, 0, ',', '.') }}</p>
                <p class="{{ $book->stock > 0 ? 'text-stone-800' : 'text-rose-800 font-bold' }}">Stok: {{ $book->stock }} · {{ $book->is_active ? 'Tampil' : 'Disembunyikan' }}</p>
                <a href="{{ route('admin.books.edit', $book) }}" class="text-emerald-700 hover:underline font-medium">Edit produk &amp; stok</a>
            </div>
        @empty
            <p class="text-stone-500">Tidak ada buku.</p>
        @endforelse
    </div>

    {{ $books->links() }}
@endsection
