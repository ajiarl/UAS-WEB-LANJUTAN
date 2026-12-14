@extends('layouts.public')

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Formulir Pendaftaran PPDB Online</h1>
        <p class="text-slate-500 mt-1">Isi seluruh data dengan benar sesuai dokumen resmi (KK & Ijazah/SKL).</p>
    </div>

    @if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
        <div class="font-bold mb-1">Terdapat kesalahan pada isian Anda:</div>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('ppdb.register.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-8">
        @csrf

        <!-- Pilihan Gelombang & Jurusan -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">1. Pilihan Pendaftaran</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Gelombang Pendaftaran *</label>
                    <select name="admission_wave_id" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Gelombang --</option>
                        @foreach($waves as $wave)
                        <option value="{{ $wave->id }}" {{ old('admission_wave_id') == $wave->id ? 'selected' : '' }}>
                            {{ $wave->name }} ({{ $wave->start_date->format('d M') }} - {{ $wave->end_date->format('d M Y') }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jurusan Pilihan *</label>
                    <select name="major_id" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($majors as $major)
                        <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                            {{ $major->code }} - {{ $major->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Data Diri Siswa -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">2. Data Diri Calon Siswa</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">NISN *</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">NIK *</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Agama *</label>
                    <select name="religion" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $rel)
                        <option value="{{ $rel }}" {{ old('religion') == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tempat Lahir *</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
                    <textarea name="address" rows="2" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Asal Sekolah & Nilai -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">3. Data Asal Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Asal Sekolah (SMP/MTs) *</label>
                    <input type="text" name="school_origin" value="{{ old('school_origin') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nilai Rata-rata Rapor/Ijazah (0-100) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="average_score" value="{{ old('average_score') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">4. Data Orang Tua / Wali</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Ayah *</label>
                    <input type="text" name="father_name" value="{{ old('father_name') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Ibu *</label>
                    <input type="text" name="mother_name" value="{{ old('mother_name') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP Orang Tua *</label>
                    <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" required class="w-full rounded-xl border-slate-300 border px-3 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <!-- Upload Berkas -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">5. Unggah Berkas (Maks 2MB)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Pas Foto (JPG/PNG)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kartu Keluarga (PDF/JPG)</label>
                    <input type="file" name="kk" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ijazah / SKL (PDF/JPG)</label>
                    <input type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">
                Kirim Pendaftaran
            </button>
        </div>
    </form>
</div>
@endsection
