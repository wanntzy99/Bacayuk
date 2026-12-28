@extends('layouts.admin')

@section('title', ($category->exists ? 'Edit Kategori' : 'Tambah Kategori') . ' — BacaYuk')
@section('header', $category->exists ? 'Edit Kategori: ' . $category->name : 'Tambah Kategori Baru')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Kategori *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold">Simpan</button>
        </div>
    </form>
</div>
@endsection
