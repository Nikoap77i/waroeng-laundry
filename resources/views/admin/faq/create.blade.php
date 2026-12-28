@extends('layouts.admin')

@section('title', 'Tambah FAQ - Admin')
@section('header', 'Tambah FAQ')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
        <form action="{{ route('admin.faq.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pertanyaan</label>
                <textarea name="question" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('question') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jawaban</label>
                <textarea name="answer" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('answer') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="1" @selected(old('status', '1') == '1')>Ditampilkan</option>
                    <option value="0" @selected(old('status') === '0')>Disembunyikan</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                <a href="{{ route('admin.faq.index') }}" class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
