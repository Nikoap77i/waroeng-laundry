@extends('layouts.admin')

@section('title', 'Promosi - Admin')
@section('header', 'Promosi')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola promo diskon dan periode aktifnya.</p>
        <a href="{{ route('admin.promotions.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah Promo</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Diskon</th>
                    <th class="px-6 py-3">Periode</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($promotions as $promotion)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $promotion->title }}</td>
                        <td class="px-6 py-3 font-semibold text-sky-600">Potongan Rp{{ number_format($promotion->discount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-slate-600">{{ $promotion->start_date->format('d M Y') }} – {{ $promotion->end_date->format('d M Y') }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $promotion->status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $promotion->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right space-x-3">
                            <a href="{{ route('admin.promotions.edit', $promotion) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.promotions.destroy', $promotion) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada promosi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $promotions->links() }}</div>
@endsection
