@extends('layouts.admin')

@section('title', 'Pesanan - Admin')
@section('header', 'Pesanan & Antar-Jemput')

@section('content')
    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-6 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Pesanan</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Kode pesanan, nama, atau WA..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status Pesanan</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Order::STATUSES as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Antar-Jemput</label>
                <select name="delivery_category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="pickup" @selected($deliveryCategory === 'pickup')>Jemput dari rumah, ambil sendiri</option>
                    <option value="delivery" @selected($deliveryCategory === 'delivery')>Taruh di laundry, antar ke rumah</option>
                    <option value="pickup_delivery" @selected($deliveryCategory === 'pickup_delivery')>Antar-jemput</option>
                    <option value="self_dropoff" @selected($deliveryCategory === 'self_dropoff')>Taruh di laundry, ambil sendiri</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Jemput</label>
                <div class="flex gap-1.5">
                    <input type="date" id="filter_pickup_date" name="pickup_date" value="{{ $pickupDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <button type="button" onclick="document.getElementById('filter_pickup_date').value='{{ now()->toDateString() }}'" class="px-2.5 py-2 rounded-xl border border-slate-300 text-xs font-medium hover:bg-slate-100 shrink-0 cursor-pointer">Hari Ini</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Slot Jemput</label>
                <select name="pickup_slot" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Slot</option>
                    @foreach (\App\Models\PickupDelivery::SLOTS as $slot)
                        <option value="{{ $slot }}" @selected($pickupSlot === $slot)>{{ ucfirst($slot) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Antar</label>
                <div class="flex gap-1.5">
                    <input type="date" id="filter_delivery_date" name="delivery_date" value="{{ $deliveryDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <button type="button" onclick="document.getElementById('filter_delivery_date').value='{{ now()->toDateString() }}'" class="px-2.5 py-2 rounded-xl border border-slate-300 text-xs font-medium hover:bg-slate-100 shrink-0 cursor-pointer">Hari Ini</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Slot Antar</label>
                <select name="delivery_slot" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Slot</option>
                    @foreach (\App\Models\PickupDelivery::SLOTS as $slot)
                        <option value="{{ $slot }}" @selected($deliverySlot === $slot)>{{ ucfirst($slot) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
            <div class="flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Terapkan Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">Reset Filter</a>
            </div>
            <span class="text-sm text-slate-600">Menampilkan <strong>{{ $orders->total() }}</strong> pesanan</span>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Pelanggan</th>
                    <th class="px-6 py-3">Total Estimasi</th>
                    <th class="px-6 py-3">Kategori &amp; Jadwal</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($orders as $order)
                    @php
                        $pd = $order->pickupDelivery;
                        $catLabel = match ($pd?->service_type) {
                            'pickup' => 'Jemput dari rumah, ambil sendiri',
                            'delivery' => 'Taruh di laundry, antar ke rumah',
                            'pickup_delivery' => 'Antar-jemput',
                            default => 'Taruh di laundry, ambil sendiri',
                        };
                    @endphp
                    <tr>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $order->order_code }}</td>
                        <td class="px-6 py-3">
                            <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                            <a href="https://wa.me/{{ $order->phone }}" target="_blank" rel="noopener" class="text-xs text-emerald-600 hover:underline">{{ $order->phone }}</a>
                        </td>
                        <td class="px-6 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-xs space-y-1">
                            <div class="font-semibold text-slate-800">{{ $catLabel }}</div>
                            @if ($pd?->pickup_date)
                                <div class="text-slate-600">
                                    Jemput: {{ $pd->pickup_date->format('d M Y') }} &middot; {{ \App\Services\ScheduleHelper::slotLabel($pd->pickup_slot, $pd->pickup_date) }}
                                </div>
                            @endif
                            @if ($pd?->delivery_date)
                                <div class="text-slate-600">
                                    Antar: {{ $pd->delivery_date->format('d M Y') }} &middot; {{ \App\Services\ScheduleHelper::slotLabel($pd->delivery_slot, $pd->delivery_date) }}
                                </div>
                            @endif
                            @if ($order->arrival_at)
                                <div class="text-sky-700">
                                    Datang: {{ $order->arrival_at->format('d M Y H:i') }} (Batas: {{ $order->arrival_deadline->format('H:i') }})
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $order->status }}</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-sky-600 hover:underline font-medium">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada pesanan yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
