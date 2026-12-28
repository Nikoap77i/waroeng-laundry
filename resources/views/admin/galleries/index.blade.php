@extends('layouts.admin')

@section('title', 'Galeri - Admin')
@section('header', 'Galeri')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola foto galeri outlet dan proses laundry.</p>
        <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah Foto</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($galleries as $gallery)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-full h-48 object-cover bg-slate-100">
                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-xs font-semibold text-sky-600">{{ $gallery->category->name ?? '-' }}</span>
                    <h3 class="font-bold text-slate-900 mt-1">{{ $gallery->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1 flex-1">{{ $gallery->description ?? '-' }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end gap-3 text-sm">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                Belum ada foto galeri.
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>
@endsection
