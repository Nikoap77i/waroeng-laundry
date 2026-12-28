@extends('layouts.admin')

@section('title', 'Dashboard Admin - Waroeng Laundry')
@section('header', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Pesanan Pending</p>
            <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_orders'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Pesanan Confirmed</p>
            <p class="text-3xl font-bold text-sky-600 mt-1">{{ $stats['confirmed_orders'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Pesanan Completed</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['completed_orders'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Antar-Jemput Pending</p>
            <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $stats['pending_pickups'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-sky-600 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Antar-Jemput</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="px-6 py-3 font-semibold text-slate-900">{{ $order->order_code }}</td>
                            <td class="px-6 py-3">{{ $order->customer_name }}</td>
                            <td class="px-6 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $order->status }}</span>
                            </td>
                            <td class="px-6 py-3 text-xs text-slate-600">
                                {{ $order->pickupDelivery ? ucfirst(str_replace('_', ' & ', $order->pickupDelivery->service_type)) : 'Antar Sendiri' }}
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-sky-600 hover:underline font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
