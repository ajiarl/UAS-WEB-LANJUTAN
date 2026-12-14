@extends('layouts.public')

@section('title', 'Cek Status Pendaftaran')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Cek Status Seleksi PPDB</h1>
        <p class="text-slate-500 mt-2">Masukkan Nomor Pendaftaran (contoh: PPDB-2026-0001) atau NISN Anda.</p>
    </div>

    <form action="{{ route('ppdb.status') }}" method="GET" class="flex gap-2 mb-8">
        <input type="text" name="q" value="{{ $query }}" placeholder="Masukkan No. Pendaftaran atau NISN..." required
            class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <button type="submit" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold">
            Cari
        </button>
    </form>

    @if($query !== '')
        @if($registration)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <div>
                    <div class="text-xs text-slate-500">Nomor Pendaftaran</div>
                    <div class="text-lg font-extrabold text-indigo-600">{{ $registration->registration_number }}</div>
                </div>
                @php
                    $badge = match($registration->status) {
                        'accepted' => 'bg-emerald-100 text-emerald-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'verified' => 'bg-blue-100 text-blue-800',
                        default => 'bg-amber-100 text-amber-800',
                    };
                    $label = match($registration->status) {
                        'accepted' => 'DITERIMA',
                        'rejected' => 'DITOLAK',
                        'verified' => 'TERVERIFIKASI',
                        default => 'MENUNGGU VERIFIKASI',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $badge }}">{{ $label }}</span>
            </div>

            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-500">Nama Lengkap</dt><dd class="font-semibold text-slate-900">{{ $registration->full_name }}</dd></div>
                <div><dt class="text-slate-500">NISN</dt><dd class="font-semibold text-slate-900">{{ $registration->nisn }}</dd></div>
                <div><dt class="text-slate-500">Jurusan</dt><dd class="font-semibold text-slate-900">{{ $registration->major->name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Asal Sekolah</dt><dd class="font-semibold text-slate-900">{{ $registration->school_origin }}</dd></div>
            </dl>

            @if($registration->admin_notes)
            <div class="mt-4 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                <span class="font-bold">Catatan Panitia:</span> {{ $registration->admin_notes }}
            </div>
            @endif
        </div>
        @else
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl p-4 text-sm text-center">
            Data pendaftaran dengan kata kunci <strong>"{{ $query }}"</strong> tidak ditemukan.
        </div>
        @endif
    @endif
</div>
@endsection
