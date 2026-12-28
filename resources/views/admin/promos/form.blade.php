@extends('layouts.admin')

@section('title', ($promo->exists ? 'Edit Promo' : 'Buat Promo') . ' — BacaYuk')
@section('header', $promo->exists ? 'Edit Promo: ' . $promo->code : 'Buat Kode Promo Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
    <form action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($promo->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kode Promo *</label>
                <input type="text" name="code" value="{{ old('code', $promo->code) }}" placeholder="BACAYUK20" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Promo *</label>
                <input type="text" name="name" value="{{ old('name', $promo->name) }}" placeholder="Diskon Akhir Pekan" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi Singkat</label>
            <input type="text" name="description" value="{{ old('description', $promo->description) }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tipe Diskon *</label>
                <select name="discount_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                    <option value="percentage" {{ old('discount_type', $promo->discount_type) === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                    <option value="fixed" {{ old('discount_type', $promo->discount_type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nilai Diskon *</label>
                <input type="number" name="discount_value" value="{{ old('discount_value', $promo->discount_value) }}" min="1" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Maks. Diskon (Rp)</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $promo->max_discount) }}" min="0" placeholder="Opsional"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Min. Belanja (Rp) *</label>
                <input type="number" name="min_purchase" value="{{ old('min_purchase', $promo->min_purchase) }}" min="0" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Batas Kuota Pemakaian</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $promo->usage_limit) }}" min="1" placeholder="Kosong = Tanpa batas"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Berlaku Mulai</label>
                <input type="datetime-local" name="valid_from" value="{{ old('valid_from', $promo->valid_from?->format('Y-m-d\TH:i')) }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Berakhir Pada</label>
                <input type="datetime-local" name="valid_until" value="{{ old('valid_until', $promo->valid_until?->format('Y-m-d\TH:i')) }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-stone-700 pt-1">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promo->is_active ?? true) ? 'checked' : '' }} class="rounded text-emerald-700">
            <span>Aktifkan kode promo ini</span>
        </label>

        <div class="flex justify-end gap-3 pt-3 border-t border-stone-100">
            <a href="{{ route('admin.promos.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold">Simpan Promo</button>
        </div>
    </form>
</div>
@endsection
