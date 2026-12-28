@extends('layouts.admin')

@section('title', 'FAQ - Admin')
@section('header', 'FAQ')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-slate-600">Kelola pertanyaan yang sering diajukan pelanggan.</p>
        <a href="{{ route('admin.faq.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">+ Tambah FAQ</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Pertanyaan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($faqs as $faq)
                    <tr>
                        <td class="px-6 py-3 font-medium text-sky-600">{{ $faq->category }}</td>
                        <td class="px-6 py-3 font-semibold text-slate-900">{{ $faq->question }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $faq->status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $faq->status ? 'Ditampilkan' : 'Disembunyikan' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right space-x-3">
                            <a href="{{ route('admin.faq.edit', $faq) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.faq.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada FAQ.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $faqs->links() }}</div>
@endsection
