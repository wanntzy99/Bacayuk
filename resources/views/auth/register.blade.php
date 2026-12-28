@extends('layouts.app')

@section('title', 'Daftar Akun Pembeli — BacaYuk')

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-7">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-stone-900">Buat Akun BacaYuk</h1>
            <p class="text-sm text-stone-500 mt-1">Daftar sebagai pembeli untuk menyimpan alamat pengiriman & melacak pesanan.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-stone-700 mb-1">Nomor HP / WhatsApp</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-stone-700 mb-1">Alamat Pengiriman Lengkap</label>
                <textarea id="address" name="address" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="city" class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" placeholder="Contoh: Jakarta Selatan" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
                <div>
                    <label for="postal_code" class="block text-sm font-medium text-stone-700 mb-1">Kode Pos</label>
                    <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="12160" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required minlength="8"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition shadow-xs">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-5">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
