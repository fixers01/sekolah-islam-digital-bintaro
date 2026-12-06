<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_makes_programs_and_published_news_visible(): void
    {
        $this->freezeTime();
        $this->seed();

        $this->get(route('program'))
            ->assertOk()
            ->assertSee('Tahfidz Al-Quran 30 Juz');

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Menyiapkan Generasi Qurani dan Melek Digital');

        $this->assertDatabaseHas('site_profiles', [
            'nama_sekolah' => 'Sekolah Islam Digital Bintaro',
        ]);
    }

    public function test_database_seeder_can_run_repeatedly_without_duplicate_content(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('programs', 10);
        $this->assertDatabaseCount('articles', 1);
        $this->assertDatabaseCount('site_profiles', 1);
    }
}
