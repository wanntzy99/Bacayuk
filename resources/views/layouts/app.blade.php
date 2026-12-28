<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BacaYuk — Toko Buku Online Lokal')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-800 antialiased">
    {{-- Top Promo Bar --}}
    <div class="bg-emerald-900 text-emerald-50 text-xs py-2 px-4 text-center">
        <span class="font-medium">Selamat datang di BacaYuk!</span>
        <span class="hidden sm:inline">Gunakan kode <code class="bg-emerald-800 px-1.5 py-0.5 rounded font-semibold text-amber-300">2027NEWYEAR</code> untuk diskon 60% (min. belanja Rp 100.000).</span>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm group-hover:bg-emerald-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-stone-900">Baca<span class="text-emerald-700">Yuk</span></span>
                        <span class="hidden sm:block text-[10px] uppercase tracking-widest text-stone-400 -mt-1">Toko Buku Lokal</span>
                    </div>
                </a>

                {{-- Search Bar (Desktop) --}}
                <form action="{{ route('books.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md">
                    <div class="relative w-full">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari judul buku, penulis, atau ISBN..."
                            class="w-full pl-10 pr-4 py-2 text-sm bg-stone-100 border border-stone-200 rounded-full focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition"
                        >
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </div>
                </form>

                {{-- Navigation Links --}}
                <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                    <a href="{{ route('books.index') }}" class="px-2.5 py-1.5 rounded-lg text-stone-700 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('home', 'books.*') ? 'text-emerald-700 bg-emerald-50' : '' }}">
                        Katalog
                    </a>
                    <a href="{{ route('orders.track') }}" class="px-2.5 py-1.5 rounded-lg text-stone-700 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('orders.track') ? 'text-emerald-700 bg-emerald-50' : '' }}">
                        Lacak Resi
                    </a>

                    @if(!auth()->check() || auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-stone-700 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('cart.*') ? 'text-emerald-700 bg-emerald-50' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                            </svg>
                            <span class="hidden sm:inline">Keranjang</span>
                            @if(($cartCount ?? 0) > 0)
                                <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-xs font-bold text-white bg-amber-500 rounded-full">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 transition shadow-xs">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('orders.index') }}" class="hidden sm:inline-flex px-2.5 py-1.5 rounded-lg text-stone-700 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('orders.index', 'orders.show') ? 'text-emerald-700 bg-emerald-50' : '' }}">
                                Pesanan Saya
                            </a>
                        @endif

                        <div class="relative group">
                            <button type="button" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 transition">
                                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden lg:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </button>
                            <div class="hidden group-hover:block absolute right-0 top-full pt-1 w-48 z-50">
                                <div class="bg-white rounded-xl shadow-lg border border-stone-200 py-1.5 text-sm">
                                    <div class="px-3.5 py-2 border-b border-stone-100">
                                        <p class="font-semibold text-stone-900 truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-stone-500 truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    @if(auth()->user()->isCustomer())
                                        <a href="{{ route('orders.index') }}" class="block px-3.5 py-2 text-stone-700 hover:bg-stone-50">Pesanan Saya</a>
                                    @else
                                        <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 text-stone-700 hover:bg-stone-50">Panel Admin</a>
                                    @endif
                                    <a href="{{ route('profile.edit') }}" class="block px-3.5 py-2 text-stone-700 hover:bg-stone-50">Profil & Alamat</a>
                                    <form action="{{ route('logout') }}" method="POST" class="border-t border-stone-100 mt-1 pt-1">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3.5 py-2 text-rose-600 hover:bg-rose-50">Keluar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg text-stone-700 hover:bg-stone-100 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 transition shadow-xs">Daftar</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
        @if(session('success'))
            <div class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center justify-between gap-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <p class="font-semibold mb-1">Periksa kembali isian berikut:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-stone-900 text-stone-300 mt-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 flex items-center justify-center text-sm">B</span>
                    <span>BacaYuk</span>
                </div>
                <p class="text-sm text-stone-400 leading-relaxed">
                    Toko buku online lokal untuk menemukan buku fisik pilihan dari penerbit Indonesia, lengkap dengan simulasi ongkir transparan, promo menarik, dan pelacakan nomor resi.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Navigasi</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('books.index') }}" class="hover:text-white transition">Katalog Buku</a></li>
                    <li><a href="{{ route('orders.track') }}" class="hover:text-white transition">Lacak Pesanan & Resi</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk / Daftar</a></li>
                    @endguest
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Pembayaran & Pengiriman</h3>
                <p class="text-sm text-stone-400 mb-3">Mendukung simulasi transfer bank manual & verifikasi admin cepat:</p>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="px-2.5 py-1 rounded bg-stone-800 text-stone-200 border border-stone-700">BCA</span>
                    <span class="px-2.5 py-1 rounded bg-stone-800 text-stone-200 border border-stone-700">Mandiri</span>
                    <span class="px-2.5 py-1 rounded bg-stone-800 text-stone-200 border border-stone-700">BNI</span>
                    <span class="px-2.5 py-1 rounded bg-stone-800 text-stone-200 border border-stone-700">BRI</span>
                </div>
            </div>
        </div>
        <div class="border-t border-stone-800 py-4 text-center text-xs text-stone-500">
            &copy; {{ date('Y') }} BacaYuk — Toko Buku Online Lokal. Dibangun dengan Laravel & Tailwind CSS.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
