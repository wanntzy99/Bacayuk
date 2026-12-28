@extends('layouts.app')

@section('title', 'Profil & Alamat — BacaYuk')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-7">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-stone-100">
            <div>
                <h1 class="text-xl font-bold text-stone-900">Profil & Alamat Pengiriman</h1>
                <p class="text-sm text-stone-500">Perbarui informasi akun dan alamat default untuk checkout.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $user->isAdmin() ? 'Admin Toko' : 'Pembeli' }}
            </span>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-stone-500 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kode Pos</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <div class="pt-4 border-t border-stone-100">
                <p class="text-sm font-semibold text-stone-800 mb-3">Ubah Kata Sandi (Opsional)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi Baru</label>
                        <input type="password" name="password" minlength="8" placeholder="Biarkan kosong jika tetap"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" minlength="8"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="py-2.5 px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
