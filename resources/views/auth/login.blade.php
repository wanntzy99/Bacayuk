@extends('layouts.app')

@section('title', 'Masuk — BacaYuk')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-7">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-stone-900">Masuk ke BacaYuk</h1>
            <p class="text-sm text-stone-500 mt-1">Belanja buku lokal favorit & lacak pesanan Anda.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 text-sm">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-stone-600">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition shadow-xs">
                Masuk Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar di sini</a>
        </p>

        {{-- Demo Account Helper for Localhost --}}
        <div class="mt-6 pt-5 border-t border-stone-200 space-y-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Akun Demo Pembeli (Password: <code>password</code>)</p>
            <div class="grid grid-cols-1 {{ \App\Support\AppPort::isCustomerPort(request()) ? '' : 'sm:grid-cols-2' }} gap-2">
                <button type="button" onclick="fillDemo('pembeli@bacayuk.local')" class="text-left p-2.5 rounded-xl border border-stone-200 hover:border-emerald-400 hover:bg-emerald-50/50 transition text-xs">
                    <span class="font-semibold text-stone-800 block">Pembeli (Budi)</span>
                    <span class="text-stone-500">pembeli@bacayuk.local</span>
                </button>
                @if(!\App\Support\AppPort::isCustomerPort(request()))
                    <button type="button" onclick="fillDemo('admin@bacayuk.local')" class="text-left p-2.5 rounded-xl border border-stone-200 hover:border-emerald-400 hover:bg-emerald-50/50 transition text-xs">
                        <span class="font-semibold text-stone-800 block">Admin Toko</span>
                        <span class="text-stone-500">admin@bacayuk.local</span>
                    </button>
                @endif
            </div>
            @if(\App\Support\AppPort::isCustomerPort(request()))
                <p class="text-xs text-stone-500">
                    Admin Toko? Silakan masuk di <a href="{{ \App\Support\AppPort::adminBaseUrl(request()) }}" class="font-semibold text-emerald-700 hover:underline">Panel Admin (Port 8001)</a>.
                </p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}
</script>
@endpush
