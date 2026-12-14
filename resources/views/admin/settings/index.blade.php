@extends('layouts.admin')

@section('title', 'Pengaturan Sekolah')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Sekolah</label>
                <input type="text" name="school_name" value="{{ $settings['school_name'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun Ajaran</label>
                <input type="text" name="academic_year" value="{{ $settings['academic_year'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Tagline Sekolah</label>
            <input type="text" name="school_tagline" value="{{ $settings['school_tagline'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="school_phone" value="{{ $settings['school_phone'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="school_email" value="{{ $settings['school_email'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Sekolah</label>
            <textarea name="school_address" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $settings['school_address'] ?? '' }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Hero Landing Page</label>
            <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Subjudul Hero Landing Page</label>
            <textarea name="hero_subtitle" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
        </div>
        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
