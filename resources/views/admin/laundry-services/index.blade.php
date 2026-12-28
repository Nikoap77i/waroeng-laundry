@extends('layouts.admin')

@section('title', 'Layanan Laundry - Admin')
@section('header', 'Layanan Laundry')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola daftar layanan, harga, dan estimasi waktu.</p>
        <a href="{{ route('admin.laundry-services.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah Layanan</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Nama Layanan</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Estimasi</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($services as $service)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $service->name }}</td>
                        <td class="px-6 py-3 text-slate-600">{{ $service->category->name ?? '-' }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}</td>
                        <td class="px-6 py-3">{{ $service->estimated_time }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $service->status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $service->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right space-x-3">
                            <a href="{{ route('admin.laundry-services.edit', $service) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.laundry-services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada layanan laundry.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $services->links() }}</div>
@endsection
