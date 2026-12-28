@extends('layouts.app')

@section('title', 'Waroeng Laundry - Lidah Kulon 214, Surabaya')

@section('content')
    {{-- 1. Hero Section --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-neutral-100 border border-neutral-200 text-xs font-semibold text-neutral-700 mb-4">
                    Antar-jemput gratis, khusus Lidah Kulon, Surabaya
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-neutral-900 leading-tight">
                    Laundry bersih, wangi, dan rapi tepat waktu.
                </h1>
                <p class="mt-4 text-neutral-600 text-base leading-relaxed max-w-xl">
                    Tersedia layanan Self Service (Mesin Cuci &amp; Pengering) serta Paket Cuci Kering Lipat dan Cuci Kering Setrika di {{ config('waroeng.address') }}.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('services.index') }}" class="px-5 py-2.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition">
                        Explore Services
                    </a>
                    <a href="{{ route('queue.index') }}" class="px-5 py-2.5 rounded-md border border-neutral-300 hover:bg-neutral-100 text-neutral-900 text-sm font-medium transition">
                        Cek Antrian
                    </a>
                </div>
            </div>

            <div class="rounded-xl bg-neutral-100 border border-neutral-200 overflow-hidden h-72 sm:h-96 flex items-center justify-center">
                <img src="{{ $heroGallery?->image_url ?? asset('images/logo.png') }}"
                     alt="{{ $heroGallery?->title ?? 'Waroeng Laundry' }}"
                     loading="eager"
                     fetchpriority="high"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';this.className='max-h-full max-w-full object-contain p-8';"
                     class="{{ $heroGallery?->image_url ? 'w-full h-full object-cover' : 'max-h-full max-w-full object-contain p-8' }}">
            </div>
        </div>
    </section>

    {{-- 2. Layanan Unggulan (R-06: Carousel dengan tombol geser dan dukungan swipe) --}}
    <section class="bg-neutral-100 py-14 border-y border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-neutral-900">Layanan Laundry Unggulan</h2>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="scrollCarousel('services-carousel', -1)" class="w-9 h-9 rounded-full border border-neutral-300 bg-white hover:bg-neutral-200 flex items-center justify-center text-sm font-bold cursor-pointer" aria-label="Geser Kiri">&larr;</button>
                    <button type="button" onclick="scrollCarousel('services-carousel', 1)" class="w-9 h-9 rounded-full border border-neutral-300 bg-white hover:bg-neutral-200 flex items-center justify-center text-sm font-bold cursor-pointer" aria-label="Geser Kanan">&rarr;</button>
                    <a href="{{ route('services.index') }}" class="ml-2 text-sm text-sky-600 hover:underline font-medium">Lihat semua</a>
                </div>
            </div>

            <div id="services-carousel" class="flex gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2">
                @forelse ($featuredServices as $service)
                    <div class="snap-start shrink-0 w-72 sm:w-80 bg-white rounded-xl border border-neutral-200 p-5 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-neutral-500">{{ $service->category->name ?? 'Laundry' }}</span>
                            <h3 class="font-bold text-lg text-neutral-900 mt-1">{{ $service->name }}</h3>
                            <p class="text-sm text-neutral-600 mt-2 line-clamp-3">{{ $service->description }}</p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-neutral-100 flex items-center justify-between gap-2">
                            <span class="font-bold text-sm text-neutral-900">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-neutral-500">/ {{ $service->isPerKg() ? '3 kg' : $service->unit }}</span>
                            </span>
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="laundry_service_id" value="{{ $service->id }}">
                                <input type="hidden" name="quantity" value="{{ $service->isPerKg() ? '3' : '1' }}">
                                <button type="submit" class="px-3 py-1.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium cursor-pointer">
                                    Order
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="w-full rounded-xl border border-neutral-200 bg-white p-8 text-center text-neutral-500">
                        Belum ada layanan unggulan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 3. Promo Terbaru (R-08: 3 per halaman dengan pagination & pertahankan posisi #promo-section) --}}
    <section id="promo-section" class="bg-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-neutral-900">Promo Terbaru</h2>
                <a href="{{ route('promotions.index') }}" class="text-sm text-sky-600 hover:underline font-medium">Lihat semua promo</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($promotions as $promotion)
                    @include('partials.promotion-card', ['promotion' => $promotion])
                @empty
                    <div class="col-span-full bg-neutral-50 rounded-xl border border-neutral-200 p-8 text-center text-neutral-500">
                        Belum ada promo aktif saat ini.
                    </div>
                @endforelse
            </div>

            @if ($promotions->hasPages())
                <div class="mt-6">
                    {{ $promotions->fragment('promo-section')->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- 4. Kategori FAQ (R-02: Kategori unik dari FAQ aktif + tombol ke /faq) --}}
    <section class="bg-neutral-100 py-14 border-y border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-neutral-900">Kategori FAQ</h2>
                    <p class="text-sm text-neutral-600 mt-1">Temukan jawaban cepat berdasarkan topik pertanyaan.</p>
                </div>
                <a href="{{ route('faq.index') }}" class="px-4 py-2 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition">
                    Lihat Semua FAQ
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($faqCategories as $faqCat)
                    <a href="{{ route('faq.index') }}" class="bg-white rounded-xl border border-neutral-200 p-5 hover:border-neutral-400 transition block">
                        <div class="font-bold text-neutral-900">{{ $faqCat }}</div>
                        <div class="text-xs text-sky-600 mt-1 font-medium">Baca pertanyaan &rarr;</div>
                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-xl border border-neutral-200 p-8 text-center text-neutral-500">
                        Belum ada FAQ tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 5. Kata Pelanggan (R-07: Carousel dengan tombol geser dan dukungan swipe) --}}
    <section class="bg-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-neutral-900">Kata Pelanggan</h2>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="scrollCarousel('testimonials-carousel', -1)" class="w-9 h-9 rounded-full border border-neutral-300 bg-white hover:bg-neutral-100 flex items-center justify-center text-sm font-bold cursor-pointer" aria-label="Geser Kiri">&larr;</button>
                    <button type="button" onclick="scrollCarousel('testimonials-carousel', 1)" class="w-9 h-9 rounded-full border border-neutral-300 bg-white hover:bg-neutral-100 flex items-center justify-center text-sm font-bold cursor-pointer" aria-label="Geser Kanan">&rarr;</button>
                    <a href="{{ route('testimonials.index') }}" class="ml-2 text-sm text-sky-600 hover:underline font-medium">Semua testimoni</a>
                </div>
            </div>

            <div id="testimonials-carousel" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2">
                @forelse ($testimonials as $testimonial)
                    <div class="snap-start shrink-0 w-80 sm:w-96">
                        @include('partials.testimonial-card', ['testimonial' => $testimonial])
                    </div>
                @empty
                    <div class="w-full rounded-xl border border-neutral-200 p-8 text-center text-neutral-500">
                        Belum ada testimoni pelanggan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. Find Us (R-12: Bagian terakhir Home setelah Kata Pelanggan) --}}
    <section class="bg-neutral-100 py-14 border-t border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div>
                <h2 class="text-2xl font-bold text-neutral-900">Find Us</h2>
                <p class="mt-3 text-neutral-700 font-medium">{{ config('waroeng.address') }}</p>
                <p class="mt-2 text-sm text-neutral-600">
                    Senin–Kamis: 06.30–22.00 WIB &middot; Jumat–Minggu: 06.30–22.30 WIB
                </p>
                <a href="{{ config('waroeng.maps_url') }}" target="_blank" rel="noopener" class="inline-block mt-5 px-5 py-2.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition">
                    Buka di Google Maps
                </a>
            </div>
            <div class="rounded-xl overflow-hidden border border-neutral-200 bg-white h-72">
                <iframe src="{{ config('waroeng.maps_embed_url') }}"
                        title="Lokasi Waroeng Laundry"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <script>
        function scrollCarousel(id, dir) {
            const el = document.getElementById(id);
            if (!el) return;
            el.scrollBy({ left: dir * 340, behavior: 'smooth' });
        }
    </script>
@endsection
