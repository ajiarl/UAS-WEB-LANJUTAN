@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold uppercase tracking-wider mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Penerimaan Peserta Didik Baru {{ $settings['academic_year'] ?? '2026/2027' }}
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                {{ $settings['hero_title'] ?? 'Wujudkan Masa Depan Gemilang Bersama Kami' }}
            </h1>
            <p class="text-lg text-indigo-100 mb-8 leading-relaxed">
                {{ $settings['hero_subtitle'] ?? 'Pendaftaran peserta didik baru kini lebih mudah, cepat, dan transparan secara online. Daftar dari rumah dan pantau status seleksi Anda secara real-time.' }}
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('ppdb.register') }}" class="px-6 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold shadow-lg shadow-emerald-500/30 transition">
                    Daftar Online Sekarang
                </a>
                <a href="{{ route('ppdb.status') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold transition">
                    Cek Status Pendaftaran
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Live Stats -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100">
            <div class="text-sm text-slate-500 font-medium">Total Pendaftar</div>
            <div class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $totalRegistrations }}</div>
            <div class="text-xs text-slate-400 mt-1">Calon peserta didik terdaftar</div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100">
            <div class="text-sm text-slate-500 font-medium">Total Kuota</div>
            <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalQuota }}</div>
            <div class="text-xs text-slate-400 mt-1">Kursi tersedia tahun ini</div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100">
            <div class="text-sm text-slate-500 font-medium">Program Keahlian</div>
            <div class="text-3xl font-extrabold text-slate-800 mt-1">{{ $majors->count() }}</div>
            <div class="text-xs text-slate-400 mt-1">Kompetensi keahlian aktif</div>
        </div>
    </div>
</section>

<!-- Alur Pendaftaran -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-3xl font-extrabold text-slate-900">Alur Pendaftaran Online</h2>
        <p class="text-slate-500 mt-2">Ikuti 4 langkah mudah untuk mendaftar sebagai peserta didik baru.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $steps = [
                ['num' => '01', 'title' => 'Isi Formulir', 'desc' => 'Lengkapi data diri, asal sekolah, nilai rata-rata, dan data orang tua.'],
                ['num' => '02', 'title' => 'Unggah Berkas', 'desc' => 'Upload pas foto, Kartu Keluarga, dan Ijazah/SKL dalam format digital.'],
                ['num' => '03', 'title' => 'Verifikasi Panitia', 'desc' => 'Panitia PPDB akan memeriksa kelengkapan dan keabsahan berkas Anda.'],
                ['num' => '04', 'title' => 'Pengumuman', 'desc' => 'Cek hasil seleksi menggunakan Nomor Pendaftaran atau NISN Anda.'],
            ];
        @endphp
        @foreach($steps as $step)
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 font-extrabold flex items-center justify-center mb-4">
                {{ $step['num'] }}
            </div>
            <h3 class="font-bold text-slate-900 text-lg mb-2">{{ $step['title'] }}</h3>
            <p class="text-sm text-slate-500 leading-relaxed">{{ $step['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- Jurusan & Kuota -->
<section id="jurusan" class="bg-white border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900">Program Keahlian & Kuota</h2>
                <p class="text-slate-500 mt-2">Pilih jurusan yang sesuai dengan minat dan bakat Anda.</p>
            </div>
            <a href="{{ route('ppdb.register') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Daftar ke Jurusan Pilihan &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($majors as $major)
            <div class="rounded-2xl border border-slate-200 p-6 hover:border-indigo-300 hover:shadow-md transition bg-slate-50/50">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-bold">{{ $major->code }}</span>
                    <span class="text-xs font-semibold text-slate-500">Kuota: {{ $major->quota }} siswa</span>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $major->name }}</h3>
                <p class="text-sm text-slate-600 mb-4">{{ $major->description ?? 'Program keahlian unggulan dengan fasilitas praktik lengkap.' }}</p>
                <div class="text-xs text-slate-500">
                    Pendaftar saat ini: <span class="font-bold text-slate-800">{{ $major->registrations_count }}</span>
                </div>
            </div>
            @empty
            <p class="text-slate-500 col-span-3">Belum ada data jurusan.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Jadwal Gelombang -->
<section id="jadwal" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-3xl font-extrabold text-slate-900">Jadwal Gelombang Pendaftaran</h2>
        <p class="text-slate-500 mt-2">Perhatikan tanggal pembukaan dan penutupan setiap gelombang.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($waves as $wave)
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xl font-bold text-slate-900">{{ $wave->name }}</h3>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                </div>
                <p class="text-sm text-slate-600 mb-4">{{ $wave->description }}</p>
            </div>
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-sm">
                <span class="text-slate-500">Periode:</span>
                <span class="font-semibold text-slate-800">{{ $wave->start_date->format('d M Y') }} - {{ $wave->end_date->format('d M Y') }}</span>
            </div>
        </div>
        @empty
        <p class="text-slate-500 col-span-2 text-center">Belum ada gelombang pendaftaran aktif.</p>
        @endforelse
    </div>
</section>

<!-- Pengumuman -->
<section id="pengumuman" class="bg-slate-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-slate-900 mb-8">Informasi & Pengumuman Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($announcements as $item)
            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <div class="text-xs text-indigo-600 font-semibold mb-2">
                    {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h3>
                <p class="text-sm text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 180) }}</p>
            </article>
            @empty
            <p class="text-slate-500 col-span-2">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
