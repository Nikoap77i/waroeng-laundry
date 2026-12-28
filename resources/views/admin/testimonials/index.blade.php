@extends('layouts.admin')

@section('title', 'Testimoni - Admin')
@section('header', 'Testimoni')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola testimoni pelanggan yang ditampilkan di website.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah Testimoni</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Pelanggan</th>
                    <th class="px-6 py-3">Rating</th>
                    <th class="px-6 py-3">Pesan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($testimonials as $testimonial)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $testimonial->customer_name }}</td>
                        <td class="px-6 py-3 text-amber-500 font-semibold">{{ $testimonial->rating }} / 5</td>
                        <td class="px-6 py-3 text-slate-600 max-w-md truncate">{{ $testimonial->message }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $testimonial->status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $testimonial->status ? 'Publikasi' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right space-x-3">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada testimoni.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $testimonials->links() }}</div>
@endsection
