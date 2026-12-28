@extends('layouts.app')

@section('title', 'Testimonials - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Testimonials',
        'subtitle' => 'Apa kata pelanggan kami.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($testimonials as $testimonial)
                    @include('partials.testimonial-card', ['testimonial' => $testimonial])
                @empty
                    <div class="col-span-full rounded-xl border border-neutral-200 p-10 text-center text-neutral-500">
                        Belum ada testimoni terpublikasi.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $testimonials->links() }}
            </div>
        </div>
    </section>
@endsection
