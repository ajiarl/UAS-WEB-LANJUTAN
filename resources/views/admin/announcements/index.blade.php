@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="font-bold text-slate-900 mb-4">Buat Pengumuman</h2>
        <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul *</label>
                <input type="text" name="title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Pengumuman *</label>
                <textarea name="content" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-indigo-600">
                Terbitkan sekarang
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">Simpan Pengumuman</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-4">
        @forelse($announcements as $item)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-bold text-slate-900">{{ $item->title }}</h3>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $item->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $item->is_published ? 'Terbit' : 'Draft' }}
                    </span>
                </div>
                <p class="text-sm text-slate-600">{{ $item->content }}</p>
            </div>
            <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs text-red-600 hover:underline font-semibold">Hapus</button>
            </form>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400">Belum ada pengumuman.</div>
        @endforelse
    </div>
</div>
@endsection
