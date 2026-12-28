@extends('layouts.admin')

@section('title', 'Kelola Buku — BacaYuk')
@section('header', 'Manajemen Katalog Buku')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-2xl border border-stone-200 p-4 shadow-xs">
    <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-1">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, penulis, ISBN..."
            class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-emerald-600">
        <select name="category_id" class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="publisher_id" class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
            <option value="">Semua Penerbit</option>
            @foreach($publishers as $pub)
                <option value="{{ $pub->id }}" {{ request('publisher_id') == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-semibold hover:bg-stone-800">Filter</button>
    </form>

    <a href="{{ route('admin.books.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition shrink-0 text-center">
        + Tambah Buku
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Buku</th>
                    <th class="px-4 py-3">Kategori / Penerbit</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($books as $book)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-14 rounded-lg bg-stone-100 border border-stone-200 overflow-hidden shrink-0">
                                    @if($book->cover_url)
                                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-stone-900">{{ $book->title }}</p>
                                    <p class="text-xs text-stone-500">{{ $book->author }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-semibold text-stone-800 block">{{ $book->category->name }}</span>
                            <span class="text-stone-500">{{ $book->publisher->name }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-stone-900">Rp {{ number_format($book->effective_price, 0, ',', '.') }}</span>
                            @if($book->discount_percent > 0)
                                <span class="text-xs text-stone-400 line-through block">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $book->stock > 5 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $book->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($book->is_active)
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-stone-200 text-stone-600 font-semibold">Nonaktif</span>
                            @endif
                            @if($book->is_featured)
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold ml-1">Unggulan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-stone-400">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-stone-100">
        {{ $books->links() }}
    </div>
</div>
@endsection
