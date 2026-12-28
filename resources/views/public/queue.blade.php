@extends('layouts.app')

@section('title', 'Antrian Laundry - Waroeng Laundry')

@section('content')
    @include('partials.page-header', [
        'title' => 'Antrian Laundry',
        'subtitle' => 'Pantau status cucian Anda secara real-time. Halaman ini diperbarui otomatis setiap 30 detik.',
    ])

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-neutral-200 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-neutral-50 text-neutral-600 border-b border-neutral-200 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">No. Antrian</th>
                            <th class="px-6 py-3">Kode Pesanan</th>
                            <th class="px-6 py-3">Layanan</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-6 py-4 font-bold text-neutral-900">#{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-neutral-900">{{ $order->order_code }}</td>
                                <td class="px-6 py-4 text-neutral-700">
                                    {{ $order->orderDetails->map(fn ($d) => $d->laundryService->name ?? 'Layanan')->unique()->implode(', ') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($order->status === \App\Models\Order::STATUS_CONFIRMED)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">Diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-neutral-500">
                                    Belum ada pesanan dalam antrian saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        setTimeout(function () {
            window.location.reload();
        }, 30000);
    </script>
@endsection
