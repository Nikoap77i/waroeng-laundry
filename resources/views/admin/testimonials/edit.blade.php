@extends('layouts.admin')

@section('title', 'Edit Testimoni - Admin')
@section('header', 'Edit Testimoni')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pelanggan</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Rating (1–5)</label>
                <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Isi Testimoni</label>
                <textarea name="message" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('message', $testimonial->message) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto Pelanggan (opsional, maks 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm text-slate-600">
                @if ($testimonial->image_url)
                    <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->customer_name }}" class="mt-2 h-20 w-20 rounded-full object-cover">
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="1" @selected(old('status', $testimonial->status ? '1' : '0') == '1')>Publikasi</option>
                    <option value="0" @selected(old('status', $testimonial->status ? '1' : '0') == '0')>Draft</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Perbarui</button>
                <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
