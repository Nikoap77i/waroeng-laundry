@extends('layouts.admin')

@section('title', 'Tambah Promosi - Admin')
@section('header', 'Tambah Promosi')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Promo</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Diskon (Rp)</label>
                    <input type="number" step="100" min="0" name="discount" value="{{ old('discount') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berakhir</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Banner Promo (jpg, jpeg, png, webp, maks 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required class="w-full text-sm text-slate-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="1" @selected(old('status', '1') == '1')>Aktif</option>
                    <option value="0" @selected(old('status') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                <a href="{{ route('admin.promotions.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
