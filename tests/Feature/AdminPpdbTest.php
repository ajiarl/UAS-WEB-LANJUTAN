<?php

namespace Tests\Feature;

use App\Models\AdmissionWave;
use App\Models\Announcement;
use App\Models\Major;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPpdbTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::where('email', 'admin@ppdb.test')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.post'), [
            'email' => 'admin@ppdb.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.post'), [
            'email' => 'admin@ppdb.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_view_dashboard_and_filter_registrations(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard PPDB')
            ->assertSee('Ahmad Fauzi');

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['search' => 'Siti', 'status' => 'verified']))
            ->assertOk()
            ->assertSee('Siti Nurhaliza')
            ->assertDontSee('Raka Pratama');
    }

    public function test_admin_can_update_registration_status_and_export_csv(): void
    {
        $admin = $this->adminUser();
        $registration = Registration::where('registration_number', 'PPDB-2026-0003')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.registrations.status', $registration), [
                'status' => 'accepted',
                'admin_notes' => 'Berkas lengkap dan lulus seleksi.',
            ])
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame('accepted', $registration->status);
        $this->assertSame('Berkas lengkap dan lulus seleksi.', $registration->admin_notes);
        $this->assertNotNull($registration->verified_at);

        $csvResponse = $this->actingAs($admin)->get(route('admin.registrations.export'));
        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $content = $csvResponse->streamedContent();
        $this->assertStringContainsString('PPDB-2026-0001', $content);
        $this->assertStringContainsString('Ahmad Fauzi', $content);
    }

    public function test_admin_can_delete_registration_and_cleanup_files(): void
    {
        $admin = $this->adminUser();
        Storage::fake('public');

        $registration = Registration::where('registration_number', 'PPDB-2026-0003')->firstOrFail();
        Storage::disk('public')->put('ppdb/photos/test.jpg', 'img');
        $registration->update(['photo_path' => 'ppdb/photos/test.jpg']);

        $this->actingAs($admin)
            ->delete(route('admin.registrations.destroy', $registration))
            ->assertRedirect(route('admin.registrations.index'));

        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        Storage::disk('public')->assertMissing('ppdb/photos/test.jpg');
    }

    public function test_admin_can_manage_majors_waves_announcements_and_settings(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post(route('admin.majors.store'), [
                'code' => 'TKR',
                'name' => 'Teknik Kendaraan Ringan',
                'quota' => 40,
                'description' => 'Otomotif modern.',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $major = Major::where('code', 'TKR')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.majors.destroy', $major))->assertRedirect();
        $this->assertDatabaseMissing('majors', ['id' => $major->id]);

        $this->actingAs($admin)
            ->post(route('admin.waves.store'), [
                'name' => 'Gelombang 3',
                'start_date' => '2026-07-01',
                'end_date' => '2026-07-15',
                'description' => 'Gelombang tambahan.',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $wave = AdmissionWave::where('name', 'Gelombang 3')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.waves.destroy', $wave))->assertRedirect();
        $this->assertDatabaseMissing('admission_waves', ['id' => $wave->id]);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Daftar Ulang',
                'content' => 'Daftar ulang dibuka pekan depan.',
                'is_published' => 1,
            ])
            ->assertRedirect();

        $announcement = Announcement::where('title', 'Pengumuman Daftar Ulang')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.announcements.destroy', $announcement))->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'school_name' => 'SMK Negeri 2 Nusantara',
                'academic_year' => '2027/2028',
                'school_tagline' => 'Unggul dan Mandiri',
                'school_address' => 'Jl. Baru No. 1',
                'school_phone' => '021-999999',
                'school_email' => 'info@smkn2.sch.id',
                'hero_title' => 'Judul Baru',
                'hero_subtitle' => 'Subjudul Baru',
            ])
            ->assertRedirect();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SMK Negeri 2 Nusantara')
            ->assertSee('Judul Baru');
    }
}
