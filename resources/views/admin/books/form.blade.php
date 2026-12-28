@extends('layouts.admin')

@section('title', ($book->exists ? 'Edit Buku' : 'Tambah Buku') . ' — BacaYuk')
@section('header', $book->exists ? 'Edit Buku: ' . $book->title : 'Tambah Buku Baru')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
    <form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($book->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Judul Buku *</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Penulis *</label>
                <input type="text" name="author" value="{{ old('author', $book->author) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Penerbit *</label>
                <select name="publisher_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                    <option value="">-- Pilih Penerbit --</option>
                    @foreach($publishers as $pub)
                        <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id) == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" placeholder="978-xxx-xxxx-xx-x"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Harga Normal (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', $book->price) }}" min="1000" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Harga Diskon (Rp)</label>
                <input type="number" name="discount_price" value="{{ old('discount_price', $book->discount_price) }}" min="1000" placeholder="Opsional"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Berat (gram) *</label>
                <input type="number" name="weight_grams" value="{{ old('weight_grams', $book->weight_grams) }}" min="50" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Jumlah Halaman</label>
                <input type="number" name="pages" value="{{ old('pages', $book->pages) }}" min="1"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tahun Terbit</label>
                <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" min="1900" max="{{ date('Y') + 1 }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Sinopsis / Deskripsi Buku *</label>
            <textarea name="description" rows="4" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description', $book->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Upload Cover Buku (Disimpan di storage/public/covers)</label>
            <div class="flex items-center gap-4">
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="Cover saat ini" class="w-16 h-22 rounded-lg object-cover border border-stone-200">
                @endif
                <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,.svg"
                    class="text-sm text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold hover:file:bg-emerald-100">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $book->is_active ?? true) ? 'checked' : '' }} class="rounded text-emerald-700">
                <span>Tampilkan di Katalog (Aktif)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $book->is_featured) ? 'checked' : '' }} class="rounded text-emerald-700">
                <span>Tandai sebagai Buku Pilihan</span>
            </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
            <a href="{{ route('admin.books.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700 hover:bg-stone-50">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
                {{ $book->exists ? 'Simpan Perubahan' : 'Simpan Buku' }}
            </button>
        </div>
    </form>
</div>
@endsection
