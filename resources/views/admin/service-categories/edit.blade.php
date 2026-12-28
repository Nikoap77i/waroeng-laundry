@extends('layouts.admin')

@section('title', 'Edit Kategori Layanan - Admin')
@section('header', 'Edit Kategori Layanan')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.service-categories.update', $serviceCategory) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $serviceCategory->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $serviceCategory->description) }}</textarea>
            </div>
            <div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_addon" value="1" @checked(old('is_addon', $serviceCategory->is_addon)) class="rounded border-slate-300">
                    <span>Kategori Add-on / Tambahan</span>
                </label>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Perbarui</button>
                <a href="{{ route('admin.service-categories.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
