@extends('layouts.app')

@section('title', 'Promotions - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Promotions',
        'subtitle' => 'Promo yang sedang berlangsung.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse ($promotions as $promotion)
                    @include('partials.promotion-card', ['promotion' => $promotion])
                @empty
                    <div class="col-span-full rounded-xl border border-neutral-200 p-10 text-center text-neutral-500">
                        Belum ada promo aktif saat ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $promotions->links() }}
            </div>
        </div>
    </section>
@endsection
