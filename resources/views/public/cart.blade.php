@extends('layouts.app')

@section('title', 'Shopping Cart - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Shopping Cart',
        'subtitle' => 'Atur berat cucian, pilih add-on, dan pilih promo sebelum checkout.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($cart) > 0)
                <div id="cart-error-box" class="hidden mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm"></div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                    <div class="lg:col-span-2 space-y-8">
                        <div class="overflow-x-auto border-b border-neutral-200">
                            <table class="w-full text-sm text-left">
                                <thead class="text-neutral-500 border-b border-neutral-200">
                                    <tr>
                                        <th class="py-3 font-medium">Layanan</th>
                                        <th class="py-3 font-medium">Berat / Jumlah</th>
                                        <th class="py-3 font-medium">Subtotal</th>
                                        <th class="py-3 font-medium text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-200">
                                    @foreach ($cart as $key => $item)
                                        @php
                                            $isPerKg = $item['pricing_type'] === 'per_kg';
                                            $isSetrika = $isPerKg && stripos($item['name'], 'setrika') !== false;
                                        @endphp
                                        <tr data-cart-row="{{ $key }}"
                                            data-pricing-type="{{ $item['pricing_type'] }}"
                                            data-price="{{ $item['price'] }}"
                                            data-extra-kg="{{ $item['extra_kg_price'] ?? 0 }}"
                                            data-max-weight="{{ $item['max_weight'] ?? '' }}"
                                            data-package-weight="{{ $item['package_weight'] ?? '' }}"
                                            data-package-price="{{ $item['package_price'] ?? '' }}"
                                            data-is-setrika="{{ $isSetrika ? '1' : '0' }}"
                                            data-name="{{ $item['name'] }}">
                                            <td class="py-4 pr-4">
                                                <div class="font-semibold text-neutral-900">{{ $item['name'] }}</div>
                                                <div class="text-xs text-neutral-500">
                                                    @if ($isPerKg)
                                                        Rp {{ number_format($item['price'], 0, ',', '.') }} / 3 kg (+Rp {{ number_format($item['extra_kg_price'] ?? 0, 0, ',', '.') }}/kg)
                                                    @else
                                                        Rp {{ number_format($item['price'], 0, ',', '.') }} / {{ $item['unit'] }}
                                                    @endif
                                                </div>
                                                @if ($isPerKg)
                                                    <div class="text-xs font-medium text-sky-700 mt-1" data-billed-label>
                                                        {{ str_replace('.', ',', rtrim(rtrim((string) $item['quantity'], '0'), '.')) }} kg, ditagih {{ $item['billed_weight'] }} kg
                                                    </div>
                                                @endif

                                                @if ($isSetrika)
                                                    <div data-setrika-advice class="{{ $item['quantity'] < 3 ? '' : 'hidden' }} mt-2 rounded-lg bg-amber-50 border border-amber-200 p-3 text-xs text-amber-900">
                                                        <p>Berat di bawah 3 kg tetap dikenakan harga 3 kg (Rp{{ number_format($item['price'], 0, ',', '.') }}). Pertimbangkan paket Cuci Kering Lipat atau Self Service.</p>
                                                        <div class="mt-2 flex flex-wrap gap-2">
                                                            @if ($lipatService)
                                                                <a href="{{ route('services.index', ['category' => $lipatService->category_id]) }}" class="px-2.5 py-1 rounded bg-white border border-amber-300 font-medium hover:bg-amber-100">
                                                                    Pilih Cuci Kering Lipat
                                                                </a>
                                                            @endif
                                                            @if ($selfServices->isNotEmpty())
                                                                <a href="{{ route('services.index', ['category' => $selfServices->first()->category_id]) }}" class="px-2.5 py-1 rounded bg-white border border-amber-300 font-medium hover:bg-amber-100">
                                                                    Pilih Self Service
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-4 pr-4">
                                                <div class="inline-flex items-center gap-1.5">
                                                    <input type="number"
                                                           value="{{ $item['quantity'] }}"
                                                           min="{{ $isPerKg ? '0.1' : '1' }}"
                                                           @if($isPerKg && $item['max_weight']) max="{{ $item['max_weight'] }}" @endif
                                                           step="{{ $isPerKg ? '0.1' : '1' }}"
                                                           data-qty-input="{{ $key }}"
                                                           aria-label="Jumlah {{ $item['name'] }}"
                                                           class="w-24 rounded-md border border-neutral-300 px-2.5 py-1.5 text-sm text-center">
                                                    <span class="text-xs text-neutral-500">{{ $isPerKg ? 'kg' : $item['unit'] }}</span>
                                                </div>
                                            </td>
                                            <td class="py-4 pr-4 font-semibold whitespace-nowrap" data-line-subtotal>
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </td>
                                            <td class="py-4 text-right">
                                                <form action="{{ route('cart.destroy', $key) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 rounded-md border border-rose-300 text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- R-14: Add-on Tambahan (Deterjen & Pewangi) --}}
                        @if ($addonServices->isNotEmpty())
                            <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-5">
                                <h3 class="font-bold text-base text-neutral-900 mb-3">Tambahan (Add-on)</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($addonServices as $addon)
                                        @php
                                            $inCartQty = $cart[(string) $addon->id]['quantity'] ?? 0;
                                        @endphp
                                        <div class="bg-white rounded-lg border border-neutral-200 p-4 flex items-center justify-between gap-3">
                                            <div>
                                                <div class="font-semibold text-sm text-neutral-900">{{ $addon->name }}</div>
                                                <div class="text-xs text-neutral-500">Rp {{ number_format($addon->price, 0, ',', '.') }} / {{ $addon->unit }}</div>
                                            </div>
                                            <form action="{{ route('cart.store') }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                <input type="hidden" name="laundry_service_id" value="{{ $addon->id }}">
                                                <input type="number" name="quantity" value="1" min="1" step="1" class="w-16 rounded-md border border-neutral-300 px-2 py-1 text-sm text-center">
                                                <button type="submit" class="px-3 py-1.5 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium cursor-pointer">
                                                    + Tambah
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-neutral-300 bg-white hover:bg-neutral-100 text-neutral-900 text-sm font-medium transition">
                                &larr; Lanjut Belanja
                            </a>
                        </div>
                    </div>

                    {{-- Ringkasan Cart (R-05, R-09, Section 3.4) --}}
                    <div class="rounded-xl border border-neutral-200 bg-white p-6 space-y-4">
                        <h2 class="font-bold text-lg text-neutral-900">Ringkasan Pesanan</h2>

                        <div>
                            <label for="promo-select" class="block text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-1.5">Pilih Promo</label>
                            <select id="promo-select" class="w-full rounded-md border border-neutral-300 px-3 py-2 text-sm">
                                <option value="" data-discount="0">Tanpa Promo</option>
                                @foreach ($activePromotions as $promo)
                                    <option value="{{ $promo->id }}"
                                            data-discount="{{ $promo->discount }}"
                                            @selected($selectedPromo && $selectedPromo->id === $promo->id)>
                                        {{ $promo->title }} (Potongan Rp{{ number_format($promo->discount, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2 text-sm pt-2 border-t border-neutral-200">
                            <div class="flex justify-between">
                                <span class="text-neutral-600">Subtotal</span>
                                <span id="cart-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div id="cart-discount-row" class="{{ $discountAmount > 0 ? '' : 'hidden' }} flex justify-between text-emerald-700">
                                <span>Potongan Promo</span>
                                <span id="cart-discount">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-base text-neutral-900 pt-3 border-t border-neutral-200">
                                <span>Estimasi Total</span>
                                <span id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <p class="text-xs text-neutral-600 bg-neutral-50 border border-neutral-200 rounded-lg p-3 leading-relaxed">
                            Harga di website bersifat estimasi. Harga pasti akan diinformasikan admin melalui WhatsApp atau langsung di outlet.
                        </p>

                        @if ($hasMainService)
                            <a href="{{ route('checkout.index') }}" class="block w-full text-center py-2.5 px-4 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition">
                                Checkout
                            </a>
                        @else
                            <div class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 p-3 text-xs">
                                Minimal satu layanan utama harus dipilih. Add-on tidak dapat dipesan sendiri.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="rounded-xl border border-neutral-200 p-12 text-center">
                    <p class="text-neutral-600 mb-4">Keranjang Anda masih kosong.</p>
                    <a href="{{ route('services.index') }}" class="inline-block px-5 py-2.5 rounded-md bg-neutral-900 text-white text-sm font-medium">
                        Lanjut Belanja
                    </a>
                </div>
            @endif
        </div>
    </section>

    <script>
        (function () {
            const csrf = '{{ csrf_token() }}';
            const errorBox = document.getElementById('cart-error-box');

            function formatRp(num) {
                return 'Rp ' + Math.round(num).toLocaleString('id-ID');
            }

            function calcRow(row, qty) {
                const type = row.dataset.pricingType;
                const price = parseFloat(row.dataset.price || 0);
                if (type !== 'per_kg') {
                    return price * Math.max(1, Math.round(qty));
                }

                const billed = Math.max(3, Math.floor(qty + 0.5));
                const extraKg = parseFloat(row.dataset.extraKg || 0);
                const pkgWeight = row.dataset.packageWeight ? parseInt(row.dataset.packageWeight, 10) : null;
                const pkgPrice = row.dataset.packagePrice ? parseFloat(row.dataset.packagePrice) : null;

                if (pkgWeight && pkgPrice !== null) {
                    if (billed <= pkgWeight) {
                        return Math.min(price + (billed - 3) * extraKg, pkgPrice);
                    }
                    return pkgPrice + (billed - pkgWeight) * extraKg;
                }
                return price + (billed - 3) * extraKg;
            }

            function recalculateTotals() {
                let subtotal = 0;
                document.querySelectorAll('[data-cart-row]').forEach(row => {
                    const input = row.querySelector('[data-qty-input]');
                    const qty = parseFloat((input.value || '0').replace(',', '.')) || 0;
                    const lineSub = calcRow(row, qty);
                    subtotal += lineSub;

                    row.querySelector('[data-line-subtotal]').textContent = formatRp(lineSub);

                    if (row.dataset.pricingType === 'per_kg') {
                        const billed = Math.max(3, Math.floor(qty + 0.5));
                        const label = row.querySelector('[data-billed-label]');
                        if (label) {
                            label.textContent = `${String(qty).replace('.', ',')} kg, ditagih ${billed} kg`;
                        }
                        if (row.dataset.isSetrika === '1') {
                            const advice = row.querySelector('[data-setrika-advice]');
                            if (advice) {
                                advice.classList.toggle('hidden', qty >= 3);
                            }
                        }
                    }
                });

                const promoSelect = document.getElementById('promo-select');
                const selectedOpt = promoSelect ? promoSelect.options[promoSelect.selectedIndex] : null;
                const promoDiscount = selectedOpt ? parseFloat(selectedOpt.dataset.discount || 0) : 0;
                const discountAmount = Math.min(promoDiscount, subtotal);
                const total = Math.max(0, subtotal - discountAmount);

                const subEl = document.getElementById('cart-subtotal');
                const discRow = document.getElementById('cart-discount-row');
                const discEl = document.getElementById('cart-discount');
                const totEl = document.getElementById('cart-total');

                if (subEl) subEl.textContent = formatRp(subtotal);
                if (discRow && discEl) {
                    discRow.classList.toggle('hidden', discountAmount <= 0);
                    discEl.textContent = '- ' + formatRp(discountAmount);
                }
                if (totEl) totEl.textContent = formatRp(total);
            }

            let debounceTimer = null;
            document.querySelectorAll('[data-qty-input]').forEach(input => {
                input.addEventListener('input', function () {
                    const key = this.dataset.qtyInput;
                    const row = document.querySelector(`[data-cart-row="${key}"]`);
                    const maxW = row?.dataset.maxWeight ? parseFloat(row.dataset.maxWeight) : null;
                    const val = parseFloat((this.value || '0').replace(',', '.'));

                    if (maxW && val > maxW) {
                        if (errorBox) {
                            errorBox.textContent = `Berat maksimal untuk ${row.dataset.name} adalah ${maxW} kg.`;
                            errorBox.classList.remove('hidden');
                        }
                        return;
                    }
                    if (errorBox) errorBox.classList.add('hidden');

                    recalculateTotals();

                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        fetch(`/cart/${key}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({ quantity: this.value }),
                        }).then(async res => {
                            if (!res.ok) {
                                const data = await res.json().catch(() => ({}));
                                if (errorBox && data.message) {
                                    errorBox.textContent = data.message;
                                    errorBox.classList.remove('hidden');
                                }
                            }
                        });
                    }, 300);
                });
            });

            const promoSelect = document.getElementById('promo-select');
            if (promoSelect) {
                promoSelect.addEventListener('change', function () {
                    recalculateTotals();
                    fetch('{{ route('cart.promo') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ promotion_id: this.value || null }),
                    });
                });
            }
        })();
    </script>
@endsection
