@extends('layouts.admin')

@section('title', ($publisher->exists ? 'Edit Penerbit' : 'Tambah Penerbit') . ' — BacaYuk')
@section('header', $publisher->exists ? 'Edit Penerbit: ' . $publisher->name : 'Tambah Penerbit Baru')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
    <form action="{{ $publisher->exists ? route('admin.publishers.update', $publisher) : route('admin.publishers.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($publisher->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Penerbit *</label>
            <input type="text" name="name" value="{{ old('name', $publisher->name) }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Kota Asal</label>
            <input type="text" name="city" value="{{ old('city', $publisher->city) }}" placeholder="Contoh: Yogyakarta"
                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description', $publisher->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.publishers.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold">Simpan</button>
        </div>
    </form>
</div>
@endsection
