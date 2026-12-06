<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProgramReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_a_pdf_program_report_in_the_browser(): void
    {
        $admin = User::factory()->create();
        Program::query()->create([
            'nama_program' => 'Tahfidz Unggulan',
            'deskripsi' => 'Program hafalan Al-Quran.',
            'kategori' => 'Tahfidz',
            'jenjang' => 'SMP',
            'durasi' => '3 Tahun',
            'gambar' => 'program/tahfidz.jpg',
        ]);

        $response = $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.reports.programs'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=laporan-program.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
