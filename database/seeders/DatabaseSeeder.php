<?php

namespace Database\Seeders;

use App\Models\AdmissionWave;
use App\Models\Announcement;
use App\Models\Major;
use App\Models\Registration;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ppdb.test'],
            [
                'name' => 'Administrator PPDB',
                'password' => Hash::make('password'),
            ]
        );

        $settings = [
            'school_name' => 'SMK Negeri 1 Nusantara',
            'school_tagline' => 'Mencetak Generasi Unggul, Berkarakter, dan Siap Kerja.',
            'school_address' => 'Jl. Pendidikan No. 123, Kota Harapan, Indonesia',
            'school_phone' => '(021) 555-0123',
            'school_email' => 'ppdb@smkn1nusantara.sch.id',
            'academic_year' => '2026/2027',
            'hero_title' => 'Wujudkan Masa Depan Gemilang Bersama Kami',
            'hero_subtitle' => 'Penerimaan Peserta Didik Baru (PPDB) Online Tahun Ajaran 2026/2027. Daftar dari mana saja dengan mudah, cepat, dan transparan.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $rpl = Major::updateOrCreate(['code' => 'RPL'], [
            'name' => 'Rekayasa Perangkat Lunak',
            'quota' => 72,
            'description' => 'Mempelajari pemrograman web, mobile, dan basis data.',
            'is_active' => true,
        ]);

        $tkj = Major::updateOrCreate(['code' => 'TKJ'], [
            'name' => 'Teknik Komputer dan Jaringan',
            'quota' => 72,
            'description' => 'Fokus pada jaringan komputer, server, dan keamanan siber.',
            'is_active' => true,
        ]);

        $dkv = Major::updateOrCreate(['code' => 'DKV'], [
            'name' => 'Desain Komunikasi Visual',
            'quota' => 36,
            'description' => 'Kreativitas desain grafis, multimedia, dan animasi.',
            'is_active' => true,
        ]);

        Major::updateOrCreate(['code' => 'AKL'], [
            'name' => 'Akuntansi dan Keuangan Lembaga',
            'quota' => 36,
            'description' => 'Pengelolaan keuangan, perpajakan, dan akuntansi digital.',
            'is_active' => true,
        ]);

        $wave1 = AdmissionWave::updateOrCreate(['name' => 'Gelombang 1 (Jalur Prestasi)'], [
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
            'description' => 'Pendaftaran jalur prestasi akademik dan non-akademik.',
            'is_active' => true,
        ]);

        AdmissionWave::updateOrCreate(['name' => 'Gelombang 2 (Jalur Reguler)'], [
            'start_date' => now()->addDays(21)->toDateString(),
            'end_date' => now()->addDays(50)->toDateString(),
            'description' => 'Pendaftaran jalur reguler terbuka untuk seluruh lulusan SMP/MTs.',
            'is_active' => true,
        ]);

        Announcement::updateOrCreate(['slug' => 'pembukaan-ppdb-2026-2027'], [
            'title' => 'Pembukaan PPDB Online Tahun Ajaran 2026/2027',
            'content' => 'Pendaftaran peserta didik baru gelombang 1 telah resmi dibuka. Calon siswa diharapkan menyiapkan scan KK, Ijazah/SKL, dan Pas Foto terbaru.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Announcement::updateOrCreate(['slug' => 'jadwal-verifikasi-berkas'], [
            'title' => 'Informasi Jadwal Verifikasi Berkas',
            'content' => 'Verifikasi berkas dilakukan setiap hari kerja pukul 08.00 - 15.00 WIB oleh panitia PPDB. Pantau status Anda melalui menu Cek Status.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        Registration::updateOrCreate(['registration_number' => 'PPDB-2026-0001'], [
            'admission_wave_id' => $wave1->id,
            'major_id' => $rpl->id,
            'full_name' => 'Ahmad Fauzi',
            'nisn' => '0091234561',
            'nik' => '3201010101090001',
            'gender' => 'L',
            'birth_place' => 'Bandung',
            'birth_date' => '2010-05-12',
            'religion' => 'Islam',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'phone' => '081234567890',
            'email' => 'ahmad@example.com',
            'school_origin' => 'SMP Negeri 1 Bandung',
            'average_score' => 89.50,
            'father_name' => 'Budi Santoso',
            'mother_name' => 'Siti Aminah',
            'parent_phone' => '081234567891',
            'status' => 'accepted',
            'verified_at' => now(),
        ]);

        Registration::updateOrCreate(['registration_number' => 'PPDB-2026-0002'], [
            'admission_wave_id' => $wave1->id,
            'major_id' => $tkj->id,
            'full_name' => 'Siti Nurhaliza',
            'nisn' => '0091234562',
            'nik' => '3201010101090002',
            'gender' => 'P',
            'birth_place' => 'Jakarta',
            'birth_date' => '2010-08-20',
            'religion' => 'Islam',
            'address' => 'Jl. Sudirman No. 45, Jakarta',
            'phone' => '081298765432',
            'email' => 'siti@example.com',
            'school_origin' => 'SMP Negeri 5 Jakarta',
            'average_score' => 86.25,
            'father_name' => 'Hendra Wijaya',
            'mother_name' => 'Dewi Lestari',
            'parent_phone' => '081298765433',
            'status' => 'verified',
            'verified_at' => now(),
        ]);

        Registration::updateOrCreate(['registration_number' => 'PPDB-2026-0003'], [
            'admission_wave_id' => $wave1->id,
            'major_id' => $dkv->id,
            'full_name' => 'Raka Pratama',
            'nisn' => '0091234563',
            'nik' => '3201010101090003',
            'gender' => 'L',
            'birth_place' => 'Surabaya',
            'birth_date' => '2010-02-14',
            'religion' => 'Islam',
            'address' => 'Jl. Pahlawan No. 8, Surabaya',
            'phone' => '081345678901',
            'email' => 'raka@example.com',
            'school_origin' => 'SMP Negeri 2 Surabaya',
            'average_score' => 84.00,
            'father_name' => 'Agus Pratama',
            'mother_name' => 'Rina Kusuma',
            'parent_phone' => '081345678902',
            'status' => 'pending',
        ]);
    }
}
