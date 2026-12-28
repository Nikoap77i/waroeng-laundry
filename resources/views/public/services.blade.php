@extends('layouts.app')

@section('title', 'Laundry Services - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Laundry Services',
        'subtitle' => 'Pilih layanan, lalu pesan. Antar-jemput gratis, khusus Lidah Kulon, Surabaya.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('services.index', ['search' => $search]) }}"
                       class="px-4 py-1.5 rounded-full text-sm font-medium border transition {{ !$categoryId ? 'bg-neutral-900 text-white border-neutral-900' : 'bg-white text-neutral-700 border-neutral-300 hover:bg-neutral-100' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('services.index', ['category' => $category->id, 'search' => $search]) }}"
                           class="px-4 py-1.5 rounded-full text-sm font-medium border transition {{ (string) $categoryId === (string) $category->id ? 'bg-neutral-900 text-white border-neutral-900' : 'bg-white text-neutral-700 border-neutral-300 hover:bg-neutral-100' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('services.index') }}" class="flex gap-2 w-full sm:w-auto">
                    @if ($categoryId)
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari layanan..." class="w-full sm:w-64 rounded-md border border-neutral-300 px-3 py-1.5 text-sm">
                    <button type="submit" class="px-4 py-1.5 rounded-md bg-neutral-900 text-white text-sm font-medium cursor-pointer">Cari</button>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse ($services as $service)
                    @include('partials.service-card', ['service' => $service])
                @empty
                    <div class="col-span-full rounded-xl border border-neutral-200 p-10 text-center text-neutral-500">
                        Layanan tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $services->links() }}
            </div>
        </div>
    </section>
@endsection
