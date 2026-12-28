<div class="bg-white rounded-xl border border-neutral-200 p-5 flex flex-col">
    <div class="w-full h-48 rounded-lg bg-neutral-100 border border-neutral-200 overflow-hidden mb-4 flex items-center justify-center">
        <img src="{{ $promotion->image_url ?? asset('images/logo.png') }}"
             alt="{{ $promotion->title }}"
             loading="lazy"
             onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';this.className='max-h-full max-w-full object-contain p-4';"
             class="{{ $promotion->image_url ? 'w-full h-full object-cover' : 'max-h-full max-w-full object-contain p-4' }}">
    </div>
    <h3 class="font-bold text-lg text-neutral-900">{{ $promotion->title }}</h3>
    <p class="text-sm text-neutral-600 mt-1 flex-1">{{ $promotion->description }}</p>
    <div class="mt-4 pt-3 flex flex-wrap items-center justify-between gap-2">
        <span class="text-xs text-neutral-500">
            Periode: {{ $promotion->start_date->format('d M Y') }} – {{ $promotion->end_date->format('d M Y') }}
        </span>
        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-neutral-900 text-white text-xs font-semibold">
            Potongan Rp{{ number_format($promotion->discount, 0, ',', '.') }}
        </span>
    </div>
</div>
