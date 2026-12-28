<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Waroeng Laundry')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row">
    <aside class="w-full lg:w-64 bg-slate-900 text-slate-200 shrink-0 flex flex-col">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="font-bold text-white text-lg">Waroeng Admin</a>
            <button type="button" onclick="document.getElementById('admin-nav').classList.toggle('hidden')" class="lg:hidden text-slate-300 hover:text-white">
                Menu
            </button>
        </div>

        <nav id="admin-nav" class="hidden lg:block flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Pesanan &amp; Antar-Jemput</a>

            <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-slate-500">Konten</div>
            <a href="{{ route('admin.service-categories.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.service-categories.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Kategori Layanan</a>
            <a href="{{ route('admin.laundry-services.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.laundry-services.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Layanan Laundry</a>
            <a href="{{ route('admin.promotions.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.promotions.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Promosi</a>
            <a href="{{ route('admin.gallery-categories.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.gallery-categories.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Kategori Galeri</a>
            <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.galleries.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Galeri</a>
            <a href="{{ route('admin.testimonials.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.testimonials.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">Testimoni</a>
            <a href="{{ route('admin.faq.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.faq.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">FAQ</a>

            <div class="pt-4 border-t border-slate-800 mt-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sky-300 hover:bg-slate-800">Lihat Website Publik</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-300 hover:bg-slate-800 cursor-pointer">Logout</button>
                </form>
            </div>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-slate-900">@yield('header', 'Dashboard')</h1>
            <span class="text-sm text-slate-500">{{ auth()->user()->name }}</span>
        </header>

        <main class="p-6 flex-1">
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
