@extends('layouts.admin')

@section('title', 'Tambah Kategori Galeri - Admin')
@section('header', 'Tambah Kategori Galeri')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.gallery-categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                <a href="{{ route('admin.gallery-categories.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
