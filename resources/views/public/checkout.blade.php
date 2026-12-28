@extends('layouts.app')

@section('title', 'Checkout - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Checkout',
        'subtitle' => 'Antar-jemput gratis, khusus Lidah Kulon, Surabaya.',
    ])

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="checkout-errors" class="hidden mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm"></div>

            <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                @csrf
                @if ($activePromo)
                    <input type="hidden" name="promotion_id" value="{{ $activePromo->id }}">
                @endif

                <div class="lg:col-span-2 space-y-5">
                    <h2 class="text-xl font-bold text-neutral-900">Informasi Pelanggan</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-neutral-700 mb-1">Nama</label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Nama lengkap" required class="w-full rounded-md border border-neutral-300 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-neutral-700 mb-1">Nomor WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required class="w-full rounded-md border border-neutral-300 px-3.5 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-neutral-700 mb-1">Alamat Lengkap</label>
                        <textarea id="address" name="address" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW" required class="w-full rounded-md border border-neutral-300 px-3.5 py-2 text-sm">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Area Alamat</label>
                        <div class="flex flex-wrap gap-3">
                            <label class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-neutral-300 text-sm cursor-pointer">
                                <input type="radio" name="area" value="lidah_kulon" @checked(old('area', 'lidah_kulon') === 'lidah_kulon') onchange="togglePickupSection()">
                                <span>Lidah Kulon, Surabaya {{ $hasSelfService ? '' : '(Gratis Antar-Jemput)' }}</span>
                            </label>
                            <label class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-neutral-300 text-sm cursor-pointer">
                                <input type="radio" name="area" value="other" @checked(old('area') === 'other') onchange="togglePickupSection()">
                                <span>Daerah Lain (Antar &amp; Ambil Sendiri)</span>
                            </label>
                        </div>
                    </div>

                    @if ($hasSelfService)
                        <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900">
                            Pesanan berisi layanan <strong>Self Service</strong> dikerjakan langsung di outlet dan tidak menggunakan antar-jemput.
                        </div>
                        <input type="hidden" name="service_type" value="">
                    @else
                        <div id="pickup-section" class="rounded-xl border border-neutral-200 bg-neutral-50 p-5 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-neutral-900 mb-2">Pilihan Antar-Jemput (Gratis Rp 0)</label>
                                <div class="flex flex-wrap gap-2">
                                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-neutral-300 text-xs font-medium cursor-pointer">
                                        <input type="radio" name="service_type" value="" @checked(old('service_type', '') === '') onchange="toggleScheduleFields()">
                                        <span>Taruh &amp; Ambil Sendiri</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-neutral-300 text-xs font-medium cursor-pointer">
                                        <input type="radio" name="service_type" value="pickup" @checked(old('service_type') === 'pickup') onchange="toggleScheduleFields()">
                                        <span>Jemput dari Rumah, Ambil Sendiri</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-neutral-300 text-xs font-medium cursor-pointer">
                                        <input type="radio" name="service_type" value="delivery" @checked(old('service_type') === 'delivery') onchange="toggleScheduleFields()">
                                        <span>Taruh di Laundry, Antar ke Rumah</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-neutral-300 text-xs font-medium cursor-pointer">
                                        <input type="radio" name="service_type" value="pickup_delivery" @checked(old('service_type') === 'pickup_delivery') onchange="toggleScheduleFields()">
                                        <span>Antar-Jemput</span>
                                    </label>
                                </div>
                            </div>

                            <div id="pickup-fields" class="hidden space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-neutral-700 mb-1">Alamat Jemput (Lidah Kulon)</label>
                                    <input type="text" name="pickup_address" value="{{ old('pickup_address') }}" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Jemput</label>
                                        <input type="date" id="pickup_date" name="pickup_date" min="{{ now()->toDateString() }}" value="{{ old('pickup_date', now()->toDateString()) }}" onchange="refreshSlotOptions('pickup')" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-neutral-700 mb-1">Time Slot Jemput</label>
                                        <select id="pickup_slot" name="pickup_slot" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                            <option value="">-- Pilih Slot --</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="delivery-fields" class="hidden space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-neutral-700 mb-1">Alamat Antar (Lidah Kulon)</label>
                                    <input type="text" name="delivery_address" value="{{ old('delivery_address') }}" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Antar</label>
                                        <input type="date" id="delivery_date" name="delivery_date" min="{{ now()->toDateString() }}" value="{{ old('delivery_date', now()->toDateString()) }}" onchange="refreshSlotOptions('delivery')" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-neutral-700 mb-1">Time Slot Antar</label>
                                        <select id="delivery_slot" name="delivery_slot" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                                            <option value="">-- Pilih Slot --</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- R-13: Jam Kedatangan (wajib untuk semua pesanan tanpa penjemputan, termasuk Self Service) --}}
                    <div id="arrival-section" class="rounded-xl border border-neutral-200 bg-neutral-50 p-5 space-y-3">
                        <h3 class="font-semibold text-sm text-neutral-900">Jadwal Kedatangan di Outlet</h3>
                        <p class="text-xs text-neutral-600">
                            Jam buka: <strong>Senin–Kamis 06.30–22.00</strong> | <strong>Jumat–Minggu 06.30–22.30</strong>.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="arrival_date" class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Kedatangan</label>
                                <input type="date" id="arrival_date" name="arrival_date" min="{{ now()->toDateString() }}" value="{{ old('arrival_date', now()->toDateString()) }}" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="arrival_time" class="block text-xs font-medium text-neutral-700 mb-1">Jam Kedatangan</label>
                                <input type="time" id="arrival_time" name="arrival_time" value="{{ old('arrival_time') }}" class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm">
                            </div>
                        </div>
                        <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                            Batas toleransi keterlambatan kedatangan adalah <strong>5 menit</strong> dari jam yang dipilih.
                        </p>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-neutral-700 mb-1">Catatan Pesanan</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Catatan tambahan (opsional)" class="w-full rounded-md border border-neutral-300 px-3.5 py-2 text-sm">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- Ringkasan Pesanan --}}
                <div class="rounded-xl border border-neutral-200 bg-white p-6 space-y-4">
                    <h2 class="font-bold text-lg text-neutral-900">Ringkasan Pesanan</h2>
                    <div class="space-y-2 text-sm">
                        @foreach ($cart as $item)
                            <div class="flex justify-between gap-2">
                                <span class="text-neutral-700">
                                    {{ $item['name'] }}
                                    @if ($item['billed_weight'])
                                        ({{ str_replace('.', ',', rtrim(rtrim((string) $item['quantity'], '0'), '.')) }} kg, ditagih {{ $item['billed_weight'] }} kg)
                                    @else
                                        &times; {{ $item['quantity'] }} {{ $item['unit'] }}
                                    @endif
                                </span>
                                <span class="whitespace-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-neutral-200 pt-3 space-y-1.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-neutral-600">Subtotal</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($activePromo && $discountAmount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Potongan ({{ $activePromo->title }})</span>
                                <span>- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-neutral-600">Biaya Antar-Jemput</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-base text-neutral-900 pt-2 border-t border-neutral-200">
                            <span>Estimasi Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <p class="text-xs text-neutral-600 bg-neutral-50 border border-neutral-200 rounded-lg p-3 leading-relaxed">
                        Harga di website bersifat estimasi. Harga pasti akan diinformasikan admin melalui WhatsApp atau langsung di outlet.
                    </p>

                    <label class="flex items-start gap-2.5 text-xs text-neutral-700 cursor-pointer">
                        <input type="checkbox" id="agree_estimation" name="agree_estimation" value="1" @checked(old('agree_estimation')) required class="mt-0.5 rounded border-neutral-300">
                        <span>Saya mengerti bahwa harga ini masih estimasi</span>
                    </label>

                    <button type="submit" id="submit-order-btn" class="w-full py-2.5 px-4 rounded-md bg-neutral-900 hover:bg-neutral-800 text-white text-sm font-medium transition cursor-pointer">
                        Confirm Order via WhatsApp
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        const slotConfig = @json(config('waroeng.time_slots'));
        const todayStr = '{{ now()->toDateString() }}';
        const oldPickupSlot = '{{ old('pickup_slot', '') }}';
        const oldDeliverySlot = '{{ old('delivery_slot', '') }}';

        function isWeekendDate(dateStr) {
            if (!dateStr) return false;
            const d = new Date(dateStr + 'T00:00:00');
            const day = d.getDay(); // 0=Sun, 5=Fri, 6=Sat
            return day === 0 || day === 5 || day === 6;
        }

        function currentHHMM() {
            const now = new Date();
            return String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        }

        function refreshSlotOptions(prefix) {
            const dateInput = document.getElementById(prefix + '_date');
            const select = document.getElementById(prefix + '_slot');
            if (!dateInput || !select) return;

            const dateStr = dateInput.value;
            const isWeekend = isWeekendDate(dateStr);
            const isToday = dateStr === todayStr;
            const nowTime = currentHHMM();
            const currentVal = select.value || (prefix === 'pickup' ? oldPickupSlot : oldDeliverySlot);

            select.innerHTML = '<option value="">-- Pilih Slot --</option>';

            Object.entries(slotConfig).forEach(([key, cfg]) => {
                const end = isWeekend ? cfg.end_weekend : cfg.end_weekday;
                if (isToday && nowTime >= end) {
                    return; // hide ended slots today
                }
                const startFmt = cfg.start.replace(':', '.');
                const endFmt = end.replace(':', '.');
                const opt = document.createElement('option');
                opt.value = key;
                opt.textContent = `${cfg.label} (${startFmt}–${endFmt})`;
                if (key === currentVal) opt.selected = true;
                select.appendChild(opt);
            });
        }

        function togglePickupSection() {
            const area = document.querySelector('input[name="area"]:checked')?.value;
            const pickupSection = document.getElementById('pickup-section');
            if (pickupSection) {
                if (area === 'lidah_kulon') {
                    pickupSection.classList.remove('hidden');
                } else {
                    pickupSection.classList.add('hidden');
                    const noneRadio = document.querySelector('input[name="service_type"][value=""]');
                    if (noneRadio) noneRadio.checked = true;
                }
            }
            toggleScheduleFields();
        }

        function toggleScheduleFields() {
            const area = document.querySelector('input[name="area"]:checked')?.value;
            const serviceTypeRadio = document.querySelector('input[name="service_type"]:checked');
            const serviceType = serviceTypeRadio ? serviceTypeRadio.value : '';
            const pickupFields = document.getElementById('pickup-fields');
            const deliveryFields = document.getElementById('delivery-fields');
            const arrivalSection = document.getElementById('arrival-section');

            const needsPickup = area === 'lidah_kulon' && (serviceType === 'pickup' || serviceType === 'pickup_delivery');
            const needsDelivery = area === 'lidah_kulon' && (serviceType === 'delivery' || serviceType === 'pickup_delivery');

            if (pickupFields) pickupFields.classList.toggle('hidden', !needsPickup);
            if (deliveryFields) deliveryFields.classList.toggle('hidden', !needsDelivery);
            if (arrivalSection) arrivalSection.classList.toggle('hidden', needsPickup);
        }

        document.addEventListener('DOMContentLoaded', () => {
            refreshSlotOptions('pickup');
            refreshSlotOptions('delivery');
            togglePickupSection();
        });

        // R-11: Open WhatsApp tab immediately on button click to avoid pop-up blocker, then redirect current tab to Home
        document.getElementById('checkout-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const errBox = document.getElementById('checkout-errors');
            errBox.classList.add('hidden');
            errBox.innerHTML = '';

            const waTab = window.open('about:blank', '_blank');
            const btn = document.getElementById('submit-order-btn');
            btn.disabled = true;

            try {
                const formData = new FormData(this);
                const res = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await res.json();

                if (!res.ok) {
                    if (waTab) waTab.close();
                    const messages = data.errors
                        ? Object.values(data.errors).flat()
                        : [data.message || 'Terjadi kesalahan validasi.'];
                    errBox.innerHTML = '<ul class="list-disc list-inside space-y-1">' + messages.map(m => `<li>${m}</li>`).join('') + '</ul>';
                    errBox.classList.remove('hidden');
                    errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    btn.disabled = false;
                    return;
                }

                if (waTab && data.whatsapp_url) {
                    waTab.location.href = data.whatsapp_url;
                }
                window.location.href = data.redirect_url || '/';
            } catch (err) {
                if (waTab) waTab.close();
                btn.disabled = false;
                this.submit();
            }
        });
    </script>
@endsection
