@extends('layouts.app')

@section('title', 'About Us - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'About Us',
        'subtitle' => 'Profil bisnis kami — Waroeng Laundry Lidah Kulon, Surabaya',
    ])

    {{-- Profil Usaha --}}
    <section class="bg-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-2xl font-bold text-neutral-900">Profil Usaha</h2>
                <p class="mt-4 text-neutral-600 text-sm sm:text-base leading-relaxed">
                    Waroeng Laundry adalah usaha jasa pencucian pakaian profesional yang berlokasi di Lidah Kulon, Surabaya. Kami melayani cuci kiloan, cuci satuan, cuci setrika, layanan express, hingga dry cleaning dengan harga transparan dan estimasi waktu yang jelas.
                </p>
                <p class="mt-3 text-neutral-600 text-sm sm:text-base leading-relaxed">
                    Untuk kenyamanan pelanggan di sekitar Lidah Kulon, kami menyediakan layanan antar-jemput gratis yang dapat dijadwalkan langsung saat pemesanan online.
                </p>
            </div>
            <div class="rounded-xl bg-neutral-100 border border-neutral-200 overflow-hidden h-72 flex items-center justify-center">
                <img src="{{ $galleries->first()?->image_url ?? asset('images/logo.png') }}"
                     alt="Tempat usaha Waroeng Laundry"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';this.className='max-h-full max-w-full object-contain p-8';"
                     class="{{ $galleries->first()?->image_url ? 'w-full h-full object-cover' : 'max-h-full max-w-full object-contain p-8' }}">
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-neutral-100 py-14 border-y border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-neutral-200 p-6">
                <h3 class="font-bold text-lg text-neutral-900">Visi</h3>
                <p class="mt-3 text-sm text-neutral-600 leading-relaxed">
                    Menjadi layanan laundry pilihan utama masyarakat Surabaya Barat dengan kualitas cucian higienis, rapi, wangi, dan pelayanan tepat waktu.
                </p>
            </div>
            <div class="bg-white rounded-xl border border-neutral-200 p-6">
                <h3 class="font-bold text-lg text-neutral-900">Misi</h3>
                <ol class="mt-3 list-decimal list-inside space-y-1.5 text-sm text-neutral-600">
                    <li>Menjaga kebersihan dengan sistem satu mesin untuk satu pelanggan.</li>
                    <li>Memberikan estimasi harga dan waktu pengerjaan yang transparan.</li>
                    <li>Menyediakan pemesanan online mudah dan antar-jemput gratis untuk Lidah Kulon.</li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Galeri Tempat Usaha --}}
    <section class="bg-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-neutral-900 mb-6">Galeri Tempat Usaha</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @forelse ($galleries as $gallery)
                    <div class="rounded-xl bg-neutral-100 border border-neutral-200 overflow-hidden h-52">
                        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy" class="w-full h-full object-cover">
                    </div>
                @empty
                    <div class="col-span-full rounded-xl border border-neutral-200 p-8 text-center text-neutral-500">
                        Belum ada foto tempat usaha.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Keunggulan Kami --}}
    <section class="bg-neutral-100 py-14 border-t border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-neutral-900 mb-6">Keunggulan Kami</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['title' => 'Higienis & Bersih', 'desc' => 'Setiap pesanan dicuci terpisah agar pakaian tetap higienis.'],
                    ['title' => 'Wangi Tahan Lama', 'desc' => 'Menggunakan deterjen dan pewangi berkualitas aman untuk serat kain.'],
                    ['title' => 'Antar-Jemput Gratis', 'desc' => 'Gratis jemput dan antar khusus wilayah Lidah Kulon, Surabaya.'],
                    ['title' => 'Konfirmasi WhatsApp', 'desc' => 'Proses pemesanan cepat dan terhubung langsung dengan admin.'],
                ] as $item)
                    <div class="bg-white rounded-xl border border-neutral-200 p-5">
                        <h3 class="font-bold text-neutral-900">{{ $item['title'] }}</h3>
                        <p class="text-sm text-neutral-600 mt-2">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
