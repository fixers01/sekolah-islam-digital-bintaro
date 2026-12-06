<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProgramManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_program_creation_form(): void
    {
        $admin = User::factory()->create();

        $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.programs.create'))
            ->assertOk()
            ->assertSee('Tambah Program')
            ->assertSee('name="gambar"', false);
    }

    public function test_admin_can_create_a_program_with_an_uploaded_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->withSession(['admin_id' => $admin->id])
            ->post(route('admin.programs.store'), [
                'nama_program' => 'Robotika',
                'deskripsi' => 'Belajar robot dan pemrograman.',
                'kategori' => 'Digital',
                'jenjang' => 'SMA',
                'durasi' => '6 Bulan',
                'gambar' => UploadedFile::fake()->createWithContent(
                    'robot.png',
                    file_get_contents(public_path('program/logo.png')),
                ),
            ]);

        $response->assertRedirect(route('admin.programs.index'));
        $program = Program::query()->where('nama_program', 'Robotika')->firstOrFail();
        $this->assertModelExists($program);
        Storage::disk('public')->assertExists($program->gambar);
    }

    public function test_program_creation_requires_valid_fields_and_an_image(): void
    {
        $admin = User::factory()->create();

        $response = $this->withSession(['admin_id' => $admin->id])
            ->post(route('admin.programs.store'), []);

        $response->assertSessionHasErrors([
            'nama_program',
            'deskripsi',
            'kategori',
            'jenjang',
            'durasi',
            'gambar',
        ]);
        $this->assertDatabaseCount('programs', 0);
    }

    public function test_admin_can_update_and_delete_a_program(): void
    {
        $admin = User::factory()->create();
        $program = Program::query()->create([
            'nama_program' => 'Robotika',
            'deskripsi' => 'Deskripsi lama.',
            'kategori' => 'Digital',
            'jenjang' => 'SMA',
            'durasi' => '6 Bulan',
            'gambar' => 'program/robotik.jpg',
        ]);

        $updateResponse = $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.programs.update', $program), [
                'nama_program' => 'Robotika Lanjutan',
                'deskripsi' => 'Deskripsi baru.',
                'kategori' => 'Teknologi',
                'jenjang' => 'SMA',
                'durasi' => '1 Tahun',
            ]);

        $updateResponse->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama_program' => 'Robotika Lanjutan',
            'deskripsi' => 'Deskripsi baru.',
        ]);

        $deleteResponse = $this->delete(route('admin.programs.destroy', $program));

        $deleteResponse->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }
}
