<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_card_links_to_a_page_with_full_program_details(): void
    {
        $program = Program::create([
            'nama_program' => 'Tahfidz Intensif',
            'deskripsi' => 'Program hafalan Al-Quran dengan murojaah dan pendampingan harian.',
            'kategori' => 'Tahfidz',
            'jenjang' => 'SMP',
            'durasi' => '3 Tahun',
            'gambar' => 'program/tahfidz.jpg',
        ]);

        $listResponse = $this->get(route('program'));

        $listResponse->assertOk()
            ->assertSee('Detail Program', false)
            ->assertSee(route('program.show', $program), false);

        $detailResponse = $this->get(route('program.show', $program));

        $detailResponse->assertOk()
            ->assertSee('Tahfidz Intensif')
            ->assertSee('Program hafalan Al-Quran dengan murojaah dan pendampingan harian.')
            ->assertSee('Tahfidz')
            ->assertSee('SMP')
            ->assertSee('3 Tahun');
    }

    public function test_program_detail_returns_not_found_for_an_unknown_program(): void
    {
        $response = $this->get(route('program.show', ['program' => 999]));

        $response->assertNotFound();
    }
}
