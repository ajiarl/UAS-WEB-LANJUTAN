@extends('layouts.admin')

@section('title', 'Dashboard PPDB')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Total Pendaftar</div>
        <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold text-amber-600 uppercase">Menunggu</div>
        <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold text-blue-600 uppercase">Terverifikasi</div>
        <div class="text-3xl font-extrabold text-blue-600 mt-1">{{ $stats['verified'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold text-emerald-600 uppercase">Diterima</div>
        <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['accepted'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold text-red-600 uppercase">Ditolak</div>
        <div class="text-3xl font-extrabold text-red-600 mt-1">{{ $stats['rejected'] }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Pendaftar Terbaru</h2>
            <a href="{{ route('admin.registrations.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b border-slate-200">
                    <tr>
                        <th class="py-2.5">No. Daftar</th>
                        <th class="py-2.5">Nama</th>
                        <th class="py-2.5">Jurusan</th>
                        <th class="py-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentRegistrations as $reg)
                    <tr>
                        <td class="py-3 font-semibold text-indigo-600">
                            <a href="{{ route('admin.registrations.show', $reg) }}" class="hover:underline">{{ $reg->registration_number }}</a>
                        </td>
                        <td class="py-3">{{ $reg->full_name }}</td>
                        <td class="py-3 text-slate-500">{{ $reg->major->code ?? '-' }}</td>
                        <td class="py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold uppercase bg-slate-100 text-slate-700">{{ $reg->status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-slate-400">Belum ada pendaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-bold text-slate-900 mb-4">Rekap Per Jurusan</h2>
        <div class="space-y-4">
            @foreach($majors as $major)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-semibold text-slate-700">{{ $major->name }}</span>
                    <span class="text-slate-500">{{ $major->registrations_count }} / {{ $major->quota }}</span>
                </div>
                @php
                    $pct = $major->quota > 0 ? min(100, round(($major->registrations_count / $major->quota) * 100)) : 0;
                @endphp
                <div class="w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
