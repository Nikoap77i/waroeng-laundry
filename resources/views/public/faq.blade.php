@extends('layouts.app')

@section('title', 'FAQ - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Frequently Asked Questions',
        'subtitle' => 'Jawaban atas pertanyaan yang sering diajukan seputar layanan Waroeng Laundry.',
    ])

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @forelse ($faqs as $category => $items)
                <div>
                    <h2 class="text-xl font-bold text-neutral-900 mb-4">{{ $category }}</h2>
                    <div class="space-y-3">
                        @foreach ($items as $faq)
                            <details class="group rounded-xl border border-neutral-200 bg-white p-5">
                                <summary class="font-semibold text-neutral-900 cursor-pointer list-none flex items-center justify-between gap-4">
                                    <span>{{ $faq->question }}</span>
                                    <span class="text-neutral-400 group-open:rotate-180 transition">&#9662;</span>
                                </summary>
                                <p class="mt-3 text-sm text-neutral-600 leading-relaxed">{{ $faq->answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-neutral-200 p-10 text-center text-neutral-500">
                    Belum ada FAQ tersedia.
                </div>
            @endforelse
        </div>
    </section>
@endsection
