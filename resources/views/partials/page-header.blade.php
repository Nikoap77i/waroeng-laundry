<section class="bg-neutral-100 border-b border-neutral-200 py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="mt-2 text-neutral-600 max-w-2xl text-sm sm:text-base">{{ $subtitle }}</p>
        @endif
    </div>
</section>
