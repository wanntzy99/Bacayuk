<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — BacaYuk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-stone-900 text-stone-800 flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md space-y-5">
        <div class="text-center text-white space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white font-bold text-xl flex items-center justify-center mx-auto shadow-lg">
                B
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight">BacaYuk Admin Panel</h1>
            <p class="text-xs text-stone-400">Portal khusus pengelola katalog, promo, verifikasi transfer, dan resi.</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-xl p-7 space-y-5">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@bacayuk.local"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 text-sm">
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Ingat sesi admin</span>
                </label>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition shadow-xs">
                    Masuk ke Dashboard Admin
                </button>
            </form>

            <div class="pt-4 border-t border-stone-200 space-y-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Akun Demo Admin (Password: <code>password</code>)</p>
                <button type="button" onclick="document.getElementById('email').value='admin@bacayuk.local'; document.getElementById('password').value='password';"
                    class="w-full text-left p-3 rounded-xl border border-stone-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition text-xs">
                    <span class="font-semibold text-stone-800 block">Admin Toko BacaYuk</span>
                    <span class="text-stone-500">admin@bacayuk.local</span>
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-stone-400">
            Ingin berbelanja sebagai pembeli?
            <a href="{{ \App\Support\AppPort::customerBaseUrl(request()) }}" class="text-emerald-400 hover:underline font-semibold">
                Buka Storefront Pembeli (Port 8000) &rarr;
            </a>
        </p>
    </div>
</body>
</html>
