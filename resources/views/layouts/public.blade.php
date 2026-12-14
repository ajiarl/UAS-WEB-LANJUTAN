<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB Online') - {{ $settings['school_name'] ?? 'SMK Negeri 1 Nusantara' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <nav class="no-print sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-extrabold text-lg shadow-sm">
                        P
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 leading-tight">{{ $settings['school_name'] ?? 'SMK Negeri 1 Nusantara' }}</div>
                        <div class="text-xs text-slate-500">PPDB {{ $settings['academic_year'] ?? '2026/2027' }}</div>
                    </div>
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}#beranda" class="hover:text-indigo-600 transition">Beranda</a>
                    <a href="{{ route('home') }}#jurusan" class="hover:text-indigo-600 transition">Jurusan</a>
                    <a href="{{ route('home') }}#jadwal" class="hover:text-indigo-600 transition">Jadwal</a>
                    <a href="{{ route('home') }}#pengumuman" class="hover:text-indigo-600 transition">Pengumuman</a>
                    <a href="{{ route('ppdb.status') }}" class="hover:text-indigo-600 transition">Cek Status</a>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 px-3 py-2">
                        Admin
                    </a>
                    <a href="{{ route('ppdb.register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="no-print bg-slate-900 text-slate-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="font-bold text-white text-lg mb-2">{{ $settings['school_name'] ?? 'SMK Negeri 1 Nusantara' }}</div>
                <p class="text-sm text-slate-400">{{ $settings['school_tagline'] ?? 'Mencetak Generasi Unggul, Berkarakter, dan Siap Kerja.' }}</p>
            </div>
            <div>
                <div class="font-semibold text-white mb-2">Kontak Panitia PPDB</div>
                <p class="text-sm text-slate-400">{{ $settings['school_address'] ?? 'Jl. Pendidikan No. 123, Indonesia' }}</p>
                <p class="text-sm text-slate-400 mt-1">Telp: {{ $settings['school_phone'] ?? '(021) 555-0123' }}</p>
                <p class="text-sm text-slate-400">Email: {{ $settings['school_email'] ?? 'ppdb@sekolah.sch.id' }}</p>
            </div>
            <div>
                <div class="font-semibold text-white mb-2">Tautan Cepat</div>
                <ul class="space-y-1.5 text-sm text-slate-400">
                    <li><a href="{{ route('ppdb.register') }}" class="hover:text-white">Formulir Pendaftaran</a></li>
                    <li><a href="{{ route('ppdb.status') }}" class="hover:text-white">Cek Status Seleksi</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Login Administrator</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $settings['school_name'] ?? 'SMK Negeri 1 Nusantara' }}. Sistem Informasi PPDB Online.
        </div>
    </footer>
</body>
</html>
