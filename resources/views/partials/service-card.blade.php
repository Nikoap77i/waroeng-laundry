<div class="bg-white rounded-xl border border-neutral-200 p-5 flex flex-col sm:flex-row gap-5 items-stretch">
    <div class="w-full sm:w-40 h-36 sm:h-auto rounded-lg bg-neutral-100 border border-dashed border-neutral-300 flex items-center justify-center shrink-0 text-center p-3">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-neutral-500">{{ $service->category->name ?? 'Laundry' }}</div>
            <div class="mt-1 text-lg font-extrabold text-neutral-800">{{ $service->unit }}</div>
        </div>
    </div>

    <div class="flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-start justify-between gap-2">
                <h3 class="font-bold text-lg text-neutral-900">{{ $service->name }}</h3>
                @if (auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.laundry-services.edit', $service) }}" class="text-xs text-sky-600 hover:underline font-medium shrink-0">Edit</a>
                @endif
            </div>
            <p class="text-sm text-neutral-600 mt-1">{{ $service->description ?: 'Layanan laundry bersih, rapi, dan wangi.' }}</p>
            <p class="text-xs text-neutral-500 mt-2">
                Estimasi: {{ $service->estimated_time }}
                @if ($service->isPerKg())
                    &middot; Min. tagihan 3 kg{{ $service->max_weight ? ' (maks. ' . rtrim(rtrim((string) $service->max_weight, '0'), '.') . ' kg)' : '' }}
                @endif
            </p>
        </div>

        <form action="{{ route('cart.store') }}" method="POST" class="mt-4 pt-3 border-t border-neutral-100 flex flex-wrap items-center justify-between gap-3">
            @csrf
            <input type="hidden" name="laundry_service_id" value="{{ $service->id }}">
            <div class="font-bold text-base text-neutral-900">
                @if ($service->isPerKg())
                    Rp {{ number_format($service->price, 0, ',', '.') }}<span class="text-xs font-normal text-neutral-500"> / 3 kg (+Rp {{ number_format($service->extra_kg_price ?? 0, 0, ',', '.') }}/kg)</span>
                @else
                    Rp {{ number_format($service->price, 0, ',', '.') }}<span class="text-xs font-normal text-neutral-500"> / {{ $service->unit }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <input type="number"
                       name="quantity"
                       value="{{ $service->isPerKg() ? '3' : '1' }}"
                       min="{{ $service->isPerKg() ? '0.1' : '1' }}"
                       @if($service->isPerKg() && $service->max_weight) max="{{ $service->max_weight }}" @endif
                       step="{{ $service->isPerKg() ? '0.1' : '1' }}"
                       aria-label="Jumlah {{ $service->name }}"
                       class="w-20 rounded-md border border-neutral-300 px-2 py-1.5 text-sm text-center">
                <button type="submit" class="px-4 py-2 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition cursor-pointer">
                    Order Now
                </button>
            </div>
        </form>
    </div>
</div>
