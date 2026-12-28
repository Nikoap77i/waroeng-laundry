@extends('layouts.app')

@section('title', 'Gallery - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Gallery',
        'subtitle' => 'Dokumentasi tempat usaha dan proses layanan Waroeng Laundry.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="{{ route('galleries.index') }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium border transition {{ !$categoryId ? 'bg-neutral-900 text-white border-neutral-900' : 'bg-white text-neutral-700 border-neutral-300 hover:bg-neutral-100' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('galleries.index', ['category' => $category->id]) }}"
                       class="px-4 py-1.5 rounded-full text-sm font-medium border transition {{ (string) $categoryId === (string) $category->id ? 'bg-neutral-900 text-white border-neutral-900' : 'bg-white text-neutral-700 border-neutral-300 hover:bg-neutral-100' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 auto-rows-[200px]">
                @forelse ($galleries as $gallery)
                    @php
                        $isHero = $loop->first && $galleries->currentPage() === 1;
                    @endphp
                    <div class="group relative rounded-xl overflow-hidden bg-neutral-100 border border-neutral-200 {{ $isHero ? 'sm:col-span-2 sm:row-span-2' : '' }}">
                        <img src="{{ $gallery->image_url ?? asset('images/logo.png') }}"
                             alt="{{ $gallery->title }}"
                             loading="{{ $isHero ? 'eager' : 'lazy' }}"
                             @if($isHero) fetchpriority="high" @endif
                             onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';this.className='max-h-full max-w-full object-contain p-6 mx-auto';"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/30 to-transparent p-4 text-white">
                            <span class="text-[11px] uppercase tracking-wider text-neutral-300">{{ $gallery->category->name ?? '' }}</span>
                            <h3 class="font-semibold text-sm">{{ $gallery->title }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-xl border border-neutral-200 p-10 text-center text-neutral-500">
                        Belum ada foto galeri.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $galleries->links() }}
            </div>
        </div>
    </section>
@endsection
