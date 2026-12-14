@extends('layouts.public')

@section('title', 'Bukti Pendaftaran')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if(session('success'))
    <div class="no-print mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="flex items-start justify-between border-b border-slate-200 pb-6 mb-6">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-600">Kartu Bukti Pendaftaran PPDB</div>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $settings['school_name'] ?? 'SMK Negeri 1 Nusantara' }}</h1>
                <p class="text-xs text-slate-500">Tahun Ajaran {{ $settings['academic_year'] ?? '2026/2027' }}</p>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-500">Nomor Pendaftaran</div>
                <div class="text-xl font-extrabold text-indigo-600">{{ $registration->registration_number }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-500">Nama Lengkap:</span> <span class="font-semibold text-slate-900 block">{{ $registration->full_name }}</span></div>
            <div><span class="text-slate-500">NISN:</span> <span class="font-semibold text-slate-900 block">{{ $registration->nisn }}</span></div>
            <div><span class="text-slate-500">Asal Sekolah:</span> <span class="font-semibold text-slate-900 block">{{ $registration->school_origin }}</span></div>
            <div><span class="text-slate-500">Nilai Rata-rata:</span> <span class="font-semibold text-slate-900 block">{{ $registration->average_score }}</span></div>
            <div><span class="text-slate-500">Jurusan Pilihan:</span> <span class="font-semibold text-slate-900 block">{{ $registration->major->name ?? '-' }}</span></div>
            <div><span class="text-slate-500">Gelombang:</span> <span class="font-semibold text-slate-900 block">{{ $registration->admissionWave->name ?? '-' }}</span></div>
            <div><span class="text-slate-500">Tanggal Daftar:</span> <span class="font-semibold text-slate-900 block">{{ $registration->created_at->format('d M Y H:i') }}</span></div>
            <div>
                <span class="text-slate-500">Status:</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase">
                    {{ $registration->status }}
                </span>
            </div>
        </div>

        <div class="no-print mt-8 pt-6 border-t border-slate-100 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600">&larr; Kembali ke Beranda</a>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold">
                Cetak Bukti Pendaftaran
            </button>
        </div>
    </div>
</div>
@endsection
