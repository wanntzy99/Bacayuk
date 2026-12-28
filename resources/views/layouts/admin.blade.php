<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — BacaYuk')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        {{-- Sidebar --}}
        <aside class="w-full md:w-64 bg-stone-900 text-stone-200 shrink-0 flex flex-col">
            <div class="h-16 px-5 flex items-center justify-between border-b border-stone-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white font-bold flex items-center justify-center">B</span>
                    <div>
                        <span class="font-bold text-white block leading-none">BacaYuk</span>
                        <span class="text-[11px] text-emerald-400">Admin Panel</span>
                    </div>
                </a>
                @php
                    $storefrontUrl = \App\Support\AppPort::isAdminPort(request())
                        ? \App\Support\AppPort::customerBaseUrl(request())
                        : route('home');
                @endphp
                <a href="{{ $storefrontUrl }}" @if(\App\Support\AppPort::isAdminPort(request())) target="_blank" rel="noopener" @endif class="text-xs text-stone-400 hover:text-white px-2 py-1 rounded border border-stone-700">Lihat Toko</a>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Pesanan & Verifikasi</span>
                    @if(($awaitingVerificationCount ?? 0) > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-500 text-stone-950">
                            {{ $awaitingVerificationCount }}
                        </span>
                    @endif
                </a>
                <div class="pt-3 pb-1 px-3.5 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                    Katalog & Promo
                </div>
                <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.books.*') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Buku</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Kategori</span>
                </a>
                <a href="{{ route('admin.publishers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.publishers.*') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Penerbit</span>
                </a>
                <a href="{{ route('admin.promos.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.promos.*') ? 'bg-emerald-700 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <span>Kode Promo</span>
                </a>
            </nav>

            <div class="p-4 border-t border-stone-800 text-xs">
                <p class="text-stone-400 truncate">{{ auth()->user()->name }}</p>
                <p class="text-stone-500 truncate mb-2">{{ auth()->user()->email }}</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 px-3 rounded-lg bg-stone-800 hover:bg-rose-600 text-stone-200 hover:text-white transition font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-stone-200 px-6 flex items-center justify-between">
                <h1 class="text-lg font-bold text-stone-900 truncate">@yield('header', 'Dashboard Admin')</h1>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ $storefrontUrl }}" @if(\App\Support\AppPort::isAdminPort(request())) target="_blank" rel="noopener" @endif class="text-emerald-700 hover:underline font-medium">Buka Etalase Toko &rarr;</a>
                </div>
            </header>

            <main class="flex-1 p-6 space-y-5">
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

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
