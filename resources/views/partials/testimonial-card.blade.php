<div class="bg-white rounded-xl border border-neutral-200 p-5 flex flex-col justify-between">
    <div>
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ $testimonial->image_url ?? asset('images/logo.png') }}"
                     alt="{{ $testimonial->customer_name }}"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';this.className='w-10 h-10 rounded-full object-contain bg-neutral-100 border border-neutral-200 p-1';"
                     class="{{ $testimonial->image_url ? 'w-10 h-10 rounded-full object-cover border border-neutral-200' : 'w-10 h-10 rounded-full object-contain bg-neutral-100 border border-neutral-200 p-1' }}">
                <h3 class="font-bold text-sm text-neutral-900">{{ $testimonial->customer_name }}</h3>
            </div>
            <span class="px-3 py-1 rounded-full border border-neutral-300 text-xs text-neutral-600 shrink-0">Laundry</span>
        </div>
        <div class="mt-2 text-neutral-900 text-sm tracking-wider" aria-label="Rating {{ $testimonial->rating }} dari 5">
            @for ($i = 1; $i <= 5; $i++)
                <span>{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
            @endfor
        </div>
        <p class="mt-2 text-sm text-neutral-600 leading-relaxed">{{ $testimonial->message }}</p>
    </div>
</div>
