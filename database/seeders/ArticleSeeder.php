<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::query()->updateOrCreate(
            ['slug' => 'menyiapkan-generasi-qurani-dan-melek-digital'],
            [
                'judul' => 'Menyiapkan Generasi Qurani dan Melek Digital',
                'ringkasan' => 'SIDB memadukan pembelajaran Al-Quran dan penguatan karakter dengan keterampilan digital, akademik, dan bahasa.',
                'konten' => "Pembelajaran di Sekolah Islam Digital Bintaro memadukan nilai-nilai Islam dengan pengetahuan dan keterampilan yang relevan dengan perkembangan zaman.\n\nProgram Tahfidz membantu siswa membangun kebiasaan menghafal dan murojaah. Program digital seperti coding, robotik, dan desain grafis memberi ruang untuk mencoba, berkarya, dan memecahkan masalah. Program akademik, bahasa, dan kewirausahaan melengkapi pengalaman belajar.\n\nDengan pendekatan yang seimbang, siswa didorong untuk tumbuh menjadi pribadi yang berakhlak, tekun, kreatif, serta siap menghadapi masa depan. Informasi jenjang, durasi, dan materi dapat dilihat pada halaman Program.",
                'gambar' => null,
                'status' => 'published',
                'published_at' => now()->subDay(),
            ],
        );
    }
}
