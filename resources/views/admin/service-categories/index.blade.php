@extends('layouts.admin')

@section('title', 'Kategori Layanan - Admin')
@section('header', 'Kategori Layanan')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola kategori layanan laundry.</p>
        <a href="{{ route('admin.service-categories.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah Kategori</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Jumlah Layanan</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="px-6 py-3 text-slate-600">{{ $category->description ?? '-' }}</td>
                        <td class="px-6 py-3">{{ $category->laundry_services_count }}</td>
                        <td class="px-6 py-3 text-right space-x-3">
                            <a href="{{ route('admin.service-categories.edit', $category) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.service-categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada kategori layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
