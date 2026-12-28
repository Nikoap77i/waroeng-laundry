@extends('layouts.admin')

@section('title', 'Tambah Layanan Laundry - Admin')
@section('header', 'Tambah Layanan Laundry')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.laundry-services.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Harga</label>
                    <select name="pricing_type" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="per_kg" @selected(old('pricing_type', 'per_kg') === 'per_kg')>Per Kg (Paket Cuci)</option>
                        <option value="per_use" @selected(old('pricing_type') === 'per_use')>Per Pemakaian (Self Service)</option>
                        <option value="per_item" @selected(old('pricing_type') === 'per_item')>Per Item (Add-on)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Layanan</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Dasar / 3 Kg (Rp)</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Satuan</label>
                    <input type="text" name="unit" value="{{ old('unit', 'Kg') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Waktu</label>
                    <input type="text" name="estimated_time" value="{{ old('estimated_time', '2 Hari') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Tambahan / Kg (Rp)</label>
                    <input type="number" step="0.01" min="0" name="extra_kg_price" value="{{ old('extra_kg_price') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat Maksimal (Kg, opsional)</label>
                    <input type="number" step="0.1" min="1" name="max_weight" value="{{ old('max_weight') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat Paket Cap (Kg, opsional)</label>
                    <input type="number" min="1" name="package_weight" value="{{ old('package_weight') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Paket Cap (Rp, opsional)</label>
                    <input type="number" step="0.01" min="0" name="package_price" value="{{ old('package_price') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="1" @selected(old('status', '1') == '1')>Aktif</option>
                        <option value="0" @selected(old('status') === '0')>Nonaktif</option>
                    </select>
                </div>
                <div class="pt-5">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured')) class="rounded border-slate-300">
                        <span>Tampilkan di Layanan Unggulan (Home)</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                <a href="{{ route('admin.laundry-services.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
