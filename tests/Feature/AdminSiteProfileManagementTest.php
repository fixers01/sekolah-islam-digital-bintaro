<?php

namespace Tests\Feature;

use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSiteProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_school_profile_editor(): void
    {
        $admin = User::factory()->create();

        $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil Sekolah')
            ->assertSee('name="nama_sekolah"', false);
    }

    public function test_admin_can_update_the_school_profile_and_public_pages_use_it(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.profile.update'), [
                'nama_sekolah' => 'Sekolah Baru',
                'tagline' => 'Belajar dan bertumbuh.',
                'deskripsi' => 'Tentang sekolah yang telah diperbarui.',
                'visi' => 'Visi sekolah.',
                'misi' => 'Misi sekolah.',
                'alamat' => 'Jl. Pendidikan 1',
                'telepon' => '021123456',
                'email' => 'info@sekolah.test',
                'logo' => UploadedFile::fake()->createWithContent(
                    'logo.png',
                    file_get_contents(public_path('program/logo.png')),
                ),
            ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $profile = SiteProfile::query()->firstOrFail();
        $this->assertSame('Sekolah Baru', $profile->nama_sekolah);
        Storage::disk('public')->assertExists($profile->logo);
        $this->get(route('profil'))->assertOk()->assertSee('Tentang sekolah yang telah diperbarui.');
        $this->get(route('beranda'))->assertOk()->assertSee('Sekolah Baru')->assertSee('Belajar dan bertumbuh.');
    }

    public function test_profile_validation_rejects_an_invalid_email(): void
    {
        $admin = User::factory()->create();

        $response = $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.profile.update'), [
                'nama_sekolah' => 'Sekolah Baru',
                'tagline' => 'Tagline baru.',
                'deskripsi' => 'Deskripsi.',
                'visi' => 'Visi.',
                'misi' => 'Misi.',
                'email' => 'bukan-email',
            ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('site_profiles', 0);
    }
}
