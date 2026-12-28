@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code . ' - Admin')
@section('header', 'Detail Pesanan ' . $order->order_code)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-sky-600 hover:underline">&larr; Kembali ke Daftar Pesanan</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $order->customer_name }}</h2>
                        <p class="text-sm text-slate-500">WA: {{ $order->phone }}</p>
                    </div>
                    <a href="https://wa.me/{{ $order->phone }}?text={{ urlencode('Halo ' . $order->customer_name . ', terkait pesanan ' . $order->order_code . ' di Waroeng Laundry.') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Hubungi via WhatsApp
                    </a>
                </div>
                <p class="text-sm text-slate-700"><span class="font-semibold">Alamat:</span> {{ $order->address }}</p>
                @if ($order->notes)
                    <p class="text-sm text-slate-700 mt-2"><span class="font-semibold">Catatan:</span> {{ $order->notes }}</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-900">Rincian Layanan (Koreksi Berat Setelah Menimbang)</div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Layanan</th>
                            <th class="px-6 py-3">Berat / Qty</th>
                            <th class="px-6 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($order->orderDetails as $detail)
                            <tr>
                                <td class="px-6 py-3">
                                    <div class="font-semibold text-slate-900">{{ $detail->laundryService->name ?? '-' }}</div>
                                    @if ($detail->billed_weight)
                                        <div class="text-xs text-sky-700">
                                            {{ str_replace('.', ',', rtrim(rtrim((string) $detail->quantity, '0'), '.')) }} kg, ditagih {{ $detail->billed_weight }} kg
                                        </div>
                                    @endif
                                    @if ($detail->notes)
                                        <div class="text-xs text-slate-500">{{ $detail->notes }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    <form action="{{ route('admin.orders.details.update', [$order, $detail]) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" step="0.1" min="0.1" value="{{ (float) $detail->quantity }}" class="w-20 rounded-lg border border-slate-300 px-2 py-1 text-sm text-center">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-medium cursor-pointer">Hitung Ulang</button>
                                    </form>
                                </td>
                                <td class="px-6 py-3 text-right font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal_price, 0, ',', '.') }}</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Potongan {{ $order->promotion ? '(' . $order->promotion->title . ')' : '' }}</span>
                            <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-bold text-base text-slate-900 pt-2 border-t border-slate-200">
                        <span>Estimasi Total</span>
                        <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Status Pesanan --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <h3 class="font-bold text-slate-900">Status Pesanan</h3>
                <p class="text-sm text-slate-600">Saat ini: <span class="font-bold text-slate-900">{{ $order->status }}</span></p>
                @php
                    $allowedNext = \App\Models\Order::ALLOWED_TRANSITIONS[$order->status] ?? [];
                @endphp
                @if (count($allowedNext) > 0)
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            @foreach ($allowedNext as $next)
                                <option value="{{ $next }}">{{ $next }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Perbarui Status</button>
                    </form>
                @else
                    <p class="text-xs text-slate-500">Status pesanan sudah final dan tidak dapat diubah lagi.</p>
                @endif

                @if (in_array($order->status, [\App\Models\Order::STATUS_PENDING, \App\Models\Order::STATUS_CONFIRMED], true))
                    <form action="{{ route('admin.orders.expired', $order) }}" method="POST" onsubmit="return confirm('Tandai pesanan ini sebagai Expired karena customer terlambat datang?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full py-2 rounded-xl border border-amber-300 text-amber-800 hover:bg-amber-50 text-xs font-semibold cursor-pointer">
                            Tandai Expired
                        </button>
                    </form>
                @endif
            </div>

            {{-- R-13: Jam Kedatangan Customer --}}
            @if ($order->arrival_at || !$order->pickupDelivery || $order->pickupDelivery->service_type === 'delivery')
                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                    <h3 class="font-bold text-slate-900">Jam Kedatangan di Outlet</h3>

                    @if ($order->arrival_at)
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs space-y-1">
                            <div><span class="font-semibold">Jadwal Datang:</span> {{ $order->arrival_at->format('d M Y, H:i') }} WIB</div>
                            <div><span class="font-semibold text-amber-700">Batas Toleransi (5 menit):</span> {{ $order->arrival_deadline->format('d M Y, H:i') }} WIB</div>
                            @if ($order->arrived_at)
                                <div class="text-emerald-700 font-semibold">Sudah Datang pada: {{ $order->arrived_at->format('d M Y, H:i') }} WIB</div>
                            @endif
                        </div>

                        @if (!$order->arrived_at)
                            <form action="{{ route('admin.orders.arrived', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">
                                    Sudah Datang
                                </button>
                            </form>
                        @endif
                    @endif

                    <form action="{{ route('admin.orders.arrival.update', $order) }}" method="POST" class="space-y-3 pt-2 border-t border-slate-100">
                        @csrf
                        @method('PATCH')
                        <div class="text-xs font-semibold text-slate-700">Ubah / Jadwalkan Ulang Kedatangan</div>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="arrival_date" value="{{ $order->arrival_at?->format('Y-m-d') ?? now()->toDateString() }}" required class="rounded-xl border border-slate-300 px-2.5 py-1.5 text-sm">
                            <input type="time" name="arrival_time" value="{{ $order->arrival_at?->format('H:i') }}" required class="rounded-xl border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <button type="submit" class="w-full py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                            Simpan Jam Kedatangan
                        </button>
                    </form>
                </div>
            @endif

            {{-- R-16: Antar-Jemput Time Slot --}}
            @if ($order->pickupDelivery)
                @php
                    $pd = $order->pickupDelivery;
                    $oldPickupSummary = $pd->pickup_date ? ($pd->pickup_date->format('d M Y') . ' - ' . \App\Services\ScheduleHelper::slotLabel($pd->pickup_slot, $pd->pickup_date)) : '-';
                    $oldDeliverySummary = $pd->delivery_date ? ($pd->delivery_date->format('d M Y') . ' - ' . \App\Services\ScheduleHelper::slotLabel($pd->delivery_slot, $pd->delivery_date)) : '-';
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-900">Antar-Jemput (Gratis)</h3>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-sky-100 text-sky-700 font-semibold">
                            {{ ucfirst(str_replace('_', ' & ', $pd->service_type)) }}
                        </span>
                    </div>

                    @if ($pd->pickup_address)
                        <div class="text-xs text-slate-600"><span class="font-semibold text-slate-800">Alamat Jemput:</span> {{ $pd->pickup_address }}</div>
                    @endif
                    @if ($pd->delivery_address)
                        <div class="text-xs text-slate-600"><span class="font-semibold text-slate-800">Alamat Antar:</span> {{ $pd->delivery_address }}</div>
                    @endif

                    <form id="pickup-delivery-form" action="{{ route('admin.orders.pickup-delivery.update', $order) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        @if (in_array($pd->service_type, ['pickup', 'pickup_delivery']))
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Jemput</label>
                                <input type="date" id="admin_pickup_date" name="pickup_date" value="{{ $pd->pickup_date?->format('Y-m-d') }}" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Slot Jemput</label>
                                <select id="admin_pickup_slot" name="pickup_slot" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                                    @foreach (\App\Models\PickupDelivery::SLOTS as $slot)
                                        <option value="{{ $slot }}" @selected($pd->pickup_slot === $slot)>{{ \App\Services\ScheduleHelper::slotLabel($slot, $pd->pickup_date) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Status Jemput</label>
                                <select name="pickup_status" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                                    @foreach (\App\Models\PickupDelivery::STATUSES as $st)
                                        <option value="{{ $st }}" @selected($pd->pickup_status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (in_array($pd->service_type, ['delivery', 'pickup_delivery']))
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Antar</label>
                                <input type="date" id="admin_delivery_date" name="delivery_date" value="{{ $pd->delivery_date?->format('Y-m-d') }}" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Slot Antar</label>
                                <select id="admin_delivery_slot" name="delivery_slot" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                                    @foreach (\App\Models\PickupDelivery::SLOTS as $slot)
                                        <option value="{{ $slot }}" @selected($pd->delivery_slot === $slot)>{{ \App\Services\ScheduleHelper::slotLabel($slot, $pd->delivery_date) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Status Antar</label>
                                <select name="delivery_status" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                                    @foreach (\App\Models\PickupDelivery::STATUSES as $st)
                                        <option value="{{ $st }}" @selected($pd->delivery_status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Antar-Jemput</label>
                            <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">{{ $pd->notes }}</textarea>
                        </div>

                        <button type="button" onclick="openScheduleConfirmModal()" class="w-full py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                            Simpan Jadwal &amp; Status
                        </button>
                    </form>

                    <form action="{{ route('admin.orders.pickup-delivery.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus data antar-jemput (misal alamat di luar Lidah Kulon)?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-xl border border-rose-300 text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">
                            Batalkan Antar-Jemput (Di Luar Area)
                        </button>
                    </form>
                </div>

                {{-- R-16: Modal Konfirmasi Ubah Jadwal --}}
                <div id="schedule-modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
                        <h4 class="font-bold text-slate-900 text-base">Konfirmasi Perubahan Jadwal</h4>
                        <p id="schedule-modal-msg" class="text-sm text-slate-600"></p>
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs space-y-1.5" id="schedule-modal-diff"></div>
                        <a href="https://wa.me/{{ $order->phone }}" target="_blank" rel="noopener" class="block w-full text-center py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                            Buka WhatsApp Customer
                        </a>
                        <div class="flex gap-3 pt-2">
                            <button type="button" onclick="document.getElementById('schedule-modal').classList.add('hidden')" class="flex-1 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium cursor-pointer">Batal</button>
                            <button type="button" onclick="document.getElementById('pickup-delivery-form').submit()" class="flex-1 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Ubah Jadwal</button>
                        </div>
                    </div>
                </div>

                <script>
                    function openScheduleConfirmModal() {
                        const oldPickup = @json($oldPickupSummary);
                        const oldDelivery = @json($oldDeliverySummary);
                        const pDate = document.getElementById('admin_pickup_date')?.value;
                        const pSlotEl = document.getElementById('admin_pickup_slot');
                        const pSlotText = pSlotEl ? pSlotEl.options[pSlotEl.selectedIndex]?.text : '';
                        const dDate = document.getElementById('admin_delivery_date')?.value;
                        const dSlotEl = document.getElementById('admin_delivery_slot');
                        const dSlotText = dSlotEl ? dSlotEl.options[dSlotEl.selectedIndex]?.text : '';

                        const newPickup = pDate ? `${pDate} - ${pSlotText}` : '-';
                        const newDelivery = dDate ? `${dDate} - ${dSlotText}` : '-';

                        let typeText = 'jemput/antar';
                        if (pDate && !dDate) typeText = 'jemput';
                        if (!pDate && dDate) typeText = 'antar';

                        document.getElementById('schedule-modal-msg').textContent =
                            `Jadwal ${typeText} akan diubah. Jangan lupa hubungi customer untuk memberitahukan jadwal baru.`;

                        let diffHtml = '';
                        if (pDate) {
                            diffHtml += `<div><strong>Jemput Lama:</strong> ${oldPickup}</div><div><strong>Jemput Baru:</strong> ${newPickup}</div>`;
                        }
                        if (dDate) {
                            diffHtml += `<div class="pt-1"><strong>Antar Lama:</strong> ${oldDelivery}</div><div><strong>Antar Baru:</strong> ${newDelivery}</div>`;
                        }
                        document.getElementById('schedule-modal-diff').innerHTML = diffHtml;
                        document.getElementById('schedule-modal').classList.remove('hidden');
                    }
                </script>
            @endif
        </div>
    </div>
@endsection
