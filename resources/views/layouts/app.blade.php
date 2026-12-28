<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Waroeng Laundry - Lidah Kulon 214, Surabaya')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-neutral-900 antialiased min-h-screen flex flex-col">
    @if (auth()->check() && auth()->user()->is_admin)
        <div class="bg-neutral-900 text-neutral-100 text-xs py-2 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <span>Mode Admin aktif ({{ auth()->user()->name }})</span>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="underline hover:text-white font-medium">Dashboard Admin</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-rose-300 hover:text-rose-200 font-medium cursor-pointer">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- R-11: Notifikasi kanan atas setelah checkout --}}
    @if (session('order_success'))
        @php $orderSuccess = session('order_success'); @endphp
        <div id="order-success-toast" class="fixed top-20 right-4 z-50 max-w-sm w-full bg-white border border-emerald-300 shadow-xl rounded-xl p-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-emerald-800 text-sm">Order berhasil</h4>
                    <p class="text-xs text-neutral-600 mt-1">Kode Pesanan: <strong class="text-neutral-900">{{ $orderSuccess['order_code'] }}</strong></p>
                    <a href="{{ $orderSuccess['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-block mt-2.5 px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        Buka WhatsApp
                    </a>
                </div>
                <button type="button" onclick="document.getElementById('order-success-toast').remove()" class="text-neutral-400 hover:text-neutral-700 text-sm font-bold cursor-pointer">&times;</button>
            </div>
        </div>
    @endif

    <header class="bg-white border-b border-neutral-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-base tracking-tight text-neutral-900">
                        <span class="px-2.5 py-1 rounded border border-neutral-300 bg-neutral-100 text-xs font-extrabold tracking-wider">WL</span>
                        <span>Waroeng Laundry</span>
                    </a>

                    <nav class="hidden lg:flex items-center gap-5 text-sm text-neutral-600">
                        <a href="{{ route('home') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('home') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Home</a>
                        <a href="{{ route('about') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('about') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">About Us</a>
                        <a href="{{ route('services.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('services.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Layanan</a>
                        <a href="{{ route('queue.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('queue.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Antrian</a>
                        <a href="{{ route('galleries.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('galleries.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Gallery</a>
                        <a href="{{ route('promotions.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('promotions.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Promo</a>
                        <a href="{{ route('testimonials.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('testimonials.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">Testimoni</a>
                        <a href="{{ route('faq.index') }}" class="py-1 hover:text-neutral-900 {{ request()->routeIs('faq.*') ? 'text-neutral-900 font-semibold border-b-2 border-neutral-900' : '' }}">FAQ</a>
                    </nav>
                </div>

                @php
                    $cartCount = collect(session('cart', []))->count();
                @endphp
                <div class="flex items-center gap-4">
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center p-2 text-neutral-800 hover:text-neutral-950" aria-label="Keranjang Belanja">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @if ($cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold rounded-full bg-neutral-900 text-white">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('services.index') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition">
                        Order Now
                    </a>

                    <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="lg:hidden p-2 rounded-md text-neutral-600 hover:bg-neutral-100" aria-label="Toggle Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-nav" class="hidden lg:hidden pb-4 border-t border-neutral-100 pt-3 space-y-1 text-sm font-medium text-neutral-600">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Home</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">About Us</a>
                <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Layanan</a>
                <a href="{{ route('queue.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Antrian</a>
                <a href="{{ route('galleries.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Gallery</a>
                <a href="{{ route('promotions.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Promo</a>
                <a href="{{ route('testimonials.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">Testimoni</a>
                <a href="{{ route('faq.index') }}" class="block px-3 py-2 rounded-md hover:bg-neutral-100">FAQ</a>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer: R-03 (Waroeng Laundry link ke /admin/login), R-04 (Social Icons), Alamat Lidah Kulon 214 --}}
    <footer class="bg-neutral-900 text-neutral-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <h3 class="text-white font-bold text-base mb-3">
                    <a href="{{ route('admin.login') }}" class="hover:text-sky-300 transition">Waroeng Laundry</a>
                </h3>
                <p class="text-sm text-neutral-400 leading-relaxed">
                    Layanan self service mesin cuci &amp; pengering serta paket cuci kiloan di Surabaya Barat.
                </p>
                <p class="text-sm text-neutral-400 mt-2">
                    {{ config('waroeng.address') }}
                </p>
                <p class="text-sm text-neutral-400 mt-1">
                    Telp / WA: +{{ config('waroeng.whatsapp_number') }}
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold text-base mb-3">Jam Operasional</h4>
                <p class="text-sm text-neutral-400">Senin–Kamis: 06.30–22.00 WIB</p>
                <p class="text-sm text-neutral-400 mt-1">Jumat–Minggu: 06.30–22.30 WIB</p>
                <p class="text-sm text-neutral-400 mt-2">Antar-Jemput Gratis: Khusus Lidah Kulon, Surabaya</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-base mb-3">Navigasi</h4>
                <ul class="space-y-1.5 text-sm text-neutral-300">
                    <li><a href="{{ route('home') }}" class="underline hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="underline hover:text-white">About Us</a></li>
                    <li><a href="{{ route('services.index') }}" class="underline hover:text-white">Layanan</a></li>
                    <li><a href="{{ route('queue.index') }}" class="underline hover:text-white">Antrian</a></li>
                    <li><a href="{{ route('galleries.index') }}" class="underline hover:text-white">Gallery</a></li>
                    <li><a href="{{ route('promotions.index') }}" class="underline hover:text-white">Promo</a></li>
                    <li><a href="{{ route('testimonials.index') }}" class="underline hover:text-white">Testimoni</a></li>
                    <li><a href="{{ route('faq.index') }}" class="underline hover:text-white">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-base mb-3">Contact Us</h4>
                <p class="text-sm text-neutral-400">WhatsApp: +{{ config('waroeng.whatsapp_number') }}</p>

                @php
                    $social = config('waroeng.social', []);
                @endphp
                <div class="flex items-center gap-3 mt-3">
                    @if (!empty($social['instagram']))
                        <a href="{{ $social['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="p-2 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-200 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm4.25 3.5a4.5 4.5 0 110 9 4.5 4.5 0 010-9zm0 2a2.5 2.5 0 100 5 2.5 2.5 0 000-5zm4.75-2.75a1 1 0 110 2 1 1 0 010-2z"/></svg>
                        </a>
                    @endif
                    @if (!empty($social['facebook']))
                        <a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="p-2 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-200 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5H16.7V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.5v3h2.8v8h3.2z"/></svg>
                        </a>
                    @endif
                    @if (!empty($social['tiktok']))
                        <a href="{{ $social['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok" class="p-2 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-200 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.298 0 .593.044.88.13V9.4a6.33 6.33 0 00-1-.08A6.34 6.34 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1.04-.1z"/></svg>
                        </a>
                    @endif
                </div>

                <a href="https://wa.me/{{ config('waroeng.whatsapp_number') }}" target="_blank" rel="noopener" class="inline-block mt-4 px-4 py-2 rounded-md bg-white text-neutral-900 hover:bg-neutral-100 text-sm font-medium transition">
                    Chat via WhatsApp
                </a>
            </div>
        </div>
    </footer>
</body>
</html>
