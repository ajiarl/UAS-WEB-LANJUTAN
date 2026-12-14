@extends('layouts.admin')

@section('title', 'Data Pendaftar')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NISN, no. daftar..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm w-64">
            <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <select name="major_id" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Jurusan</option>
                @foreach($majors as $major)
                <option value="{{ $major->id }}" {{ request('major_id') == $major->id ? 'selected' : '' }}>{{ $major->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold">Filter</button>
        </div>
        <a href="{{ route('admin.registrations.export') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            Export CSV
        </a>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">No. Daftar</th>
                    <th class="px-5 py-3">Nama Lengkap</th>
                    <th class="px-5 py-3">NISN</th>
                    <th class="px-5 py-3">Asal Sekolah</th>
                    <th class="px-5 py-3">Jurusan</th>
                    <th class="px-5 py-3">Nilai</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $reg)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3.5 font-semibold text-indigo-600">{{ $reg->registration_number }}</td>
                    <td class="px-5 py-3.5 font-medium text-slate-900">{{ $reg->full_name }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $reg->nisn }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $reg->school_origin }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $reg->major->code ?? '-' }}</td>
                    <td class="px-5 py-3.5 font-semibold">{{ $reg->average_score }}</td>
                    <td class="px-5 py-3.5">
                        @php
                            $badge = match($reg->status) {
                                'accepted' => 'bg-emerald-100 text-emerald-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'verified' => 'bg-blue-100 text-blue-800',
                                default => 'bg-amber-100 text-amber-800',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $reg->status }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.registrations.show', $reg) }}" class="text-indigo-600 hover:underline font-semibold">Detail</a>
                        <form action="{{ route('admin.registrations.destroy', $reg) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pendaftar ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-8 text-center text-slate-400">Tidak ada data pendaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">
        {{ $registrations->links() }}
    </div>
</div>
@endsection
