@extends('layouts.admin')

@section('title', 'Detail Pendaftar')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.registrations.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">&larr; Kembali ke Data Pendaftar</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <div class="text-xs text-slate-500">Nomor Pendaftaran</div>
                <div class="text-xl font-extrabold text-indigo-600">{{ $registration->registration_number }}</div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-slate-100 text-slate-800">{{ $registration->status }}</span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-slate-500">Nama Lengkap</dt><dd class="font-semibold">{{ $registration->full_name }}</dd></div>
            <div><dt class="text-slate-500">NISN / NIK</dt><dd class="font-semibold">{{ $registration->nisn }} / {{ $registration->nik }}</dd></div>
            <div><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold">{{ $registration->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
            <div><dt class="text-slate-500">TTL</dt><dd class="font-semibold">{{ $registration->birth_place }}, {{ $registration->birth_date->format('d M Y') }}</dd></div>
            <div><dt class="text-slate-500">Agama</dt><dd class="font-semibold">{{ $registration->religion }}</dd></div>
            <div><dt class="text-slate-500">No. HP / Email</dt><dd class="font-semibold">{{ $registration->phone }} / {{ $registration->email ?? '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Alamat</dt><dd class="font-semibold">{{ $registration->address }}</dd></div>
            <div><dt class="text-slate-500">Asal Sekolah</dt><dd class="font-semibold">{{ $registration->school_origin }}</dd></div>
            <div><dt class="text-slate-500">Nilai Rata-rata</dt><dd class="font-semibold">{{ $registration->average_score }}</dd></div>
            <div><dt class="text-slate-500">Jurusan Pilihan</dt><dd class="font-semibold">{{ $registration->major->name ?? '-' }}</dd></div>
            <div><dt class="text-slate-500">Gelombang</dt><dd class="font-semibold">{{ $registration->admissionWave->name ?? '-' }}</dd></div>
            <div><dt class="text-slate-500">Nama Ayah / Ibu</dt><dd class="font-semibold">{{ $registration->father_name }} / {{ $registration->mother_name }}</dd></div>
            <div><dt class="text-slate-500">No. HP Orang Tua</dt><dd class="font-semibold">{{ $registration->parent_phone }}</dd></div>
        </dl>

        <div class="border-t border-slate-100 pt-4">
            <h3 class="font-bold text-slate-900 text-sm mb-3">Berkas Terunggah</h3>
            <div class="flex flex-wrap gap-3 text-sm">
                @if($registration->photo_path)
                <a href="{{ asset('storage/' . $registration->photo_path) }}" target="_blank" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-semibold">Lihat Pas Foto</a>
                @endif
                @if($registration->kk_path)
                <a href="{{ asset('storage/' . $registration->kk_path) }}" target="_blank" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-semibold">Lihat Kartu Keluarga</a>
                @endif
                @if($registration->ijazah_path)
                <a href="{{ asset('storage/' . $registration->ijazah_path) }}" target="_blank" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-semibold">Lihat Ijazah/SKL</a>
                @endif
                @if(!$registration->photo_path && !$registration->kk_path && !$registration->ijazah_path)
                <span class="text-slate-400 text-xs">Tidak ada berkas yang diunggah.</span>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit">
        <h3 class="font-bold text-slate-900 mb-4">Verifikasi & Keputusan</h3>
        <form action="{{ route('admin.registrations.status', $registration) }}" method="POST" class="space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Status Seleksi</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="verified" {{ $registration->status == 'verified' ? 'selected' : '' }}>Verified (Berkas Lengkap)</option>
                    <option value="accepted" {{ $registration->status == 'accepted' ? 'selected' : '' }}>Accepted (Diterima)</option>
                    <option value="rejected" {{ $registration->status == 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Panitia</label>
                <textarea name="admin_notes" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $registration->admin_notes }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
