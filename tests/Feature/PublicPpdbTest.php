<?php

namespace Tests\Feature;

use App\Models\AdmissionWave;
use App\Models\Major;
use App\Models\Registration;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPpdbTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('SMK Negeri 1 Nusantara')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Gelombang 1 (Jalur Prestasi)')
            ->assertSee('Pembukaan PPDB Online Tahun Ajaran 2026/2027');
    }

    public function test_student_can_register_with_uploaded_files_and_view_receipt(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $wave = AdmissionWave::firstOrFail();
        $major = Major::firstOrFail();

        $response = $this->post(route('ppdb.register.store'), [
            'admission_wave_id' => $wave->id,
            'major_id' => $major->id,
            'full_name' => 'Budi Santoso',
            'nisn' => '0099988776',
            'nik' => '3201010101099999',
            'gender' => 'L',
            'birth_place' => 'Semarang',
            'birth_date' => '2010-04-10',
            'religion' => 'Islam',
            'address' => 'Jl. Pemuda No. 99, Semarang',
            'phone' => '081234560000',
            'email' => 'budi.santoso@example.com',
            'school_origin' => 'SMP Negeri 3 Semarang',
            'average_score' => 91.25,
            'father_name' => 'Slamet',
            'mother_name' => 'Sri Wahyuni',
            'parent_phone' => '081234560001',
            'photo' => UploadedFile::fake()->image('foto.jpg'),
            'kk' => UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 100, 'application/pdf'),
        ]);

        $registration = Registration::where('nisn', '0099988776')->first();

        $this->assertNotNull($registration);
        $this->assertMatchesRegularExpression('/^PPDB-\d{4}-\d{4}$/', $registration->registration_number);
        $this->assertSame('pending', $registration->status);
        Storage::disk('public')->assertExists($registration->photo_path);
        Storage::disk('public')->assertExists($registration->kk_path);
        Storage::disk('public')->assertExists($registration->ijazah_path);

        $response->assertRedirect(route('ppdb.receipt', $registration->registration_number));

        $this->get(route('ppdb.receipt', $registration->registration_number))
            ->assertOk()
            ->assertSee($registration->registration_number)
            ->assertSee('Budi Santoso');
    }

    public function test_duplicate_nisn_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);

        $wave = AdmissionWave::firstOrFail();
        $major = Major::firstOrFail();

        $response = $this->from(route('ppdb.register'))->post(route('ppdb.register.store'), [
            'admission_wave_id' => $wave->id,
            'major_id' => $major->id,
            'full_name' => 'Duplikat NISN',
            'nisn' => '0091234561',
            'nik' => '3201010101090099',
            'gender' => 'L',
            'birth_place' => 'Bandung',
            'birth_date' => '2010-05-12',
            'religion' => 'Islam',
            'address' => 'Jl. Asia Afrika No. 1',
            'phone' => '081200000000',
            'school_origin' => 'SMP Negeri 1 Bandung',
            'average_score' => 85,
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
            'parent_phone' => '081200000001',
        ]);

        $response->assertRedirect(route('ppdb.register'))
            ->assertSessionHasErrors('nisn');
    }

    public function test_check_status_by_registration_number_and_nisn(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('ppdb.status', ['q' => 'PPDB-2026-0001']))
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('DITERIMA')
            ->assertDontSee('3201010101090001');

        $this->get(route('ppdb.status', ['q' => '0091234562']))
            ->assertOk()
            ->assertSee('Siti Nurhaliza')
            ->assertSee('TERVERIFIKASI');

        $this->get(route('ppdb.status', ['q' => 'TIDAK-ADA']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }
}
