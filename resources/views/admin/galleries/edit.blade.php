@extends('layouts.admin')

@section('title', 'Edit Foto Galeri - Admin')
@section('header', 'Edit Foto Galeri')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Galeri</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $gallery->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $gallery->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto (opsional, maks 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm text-slate-600">
                @if ($gallery->image_url)
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="mt-2 h-28 rounded-lg object-cover">
                @endif
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Perbarui</button>
                <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
