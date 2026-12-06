<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'nama_program' => 'Tahfidz Al-Quran 30 Juz',
                'deskripsi' => 'Program menghafal Al-Quran dengan metode talaqqi & murojaah harian bersama ustadz berpengalaman.',
                'kategori' => 'Tahfidz',
                'jenjang' => 'SMP',
                'durasi' => '3 Tahun',
                'gambar' => 'program/tahfidz.jpg',
            ],
            [
                'nama_program' => 'Coding & Programming Dasar',
                'deskripsi' => 'Belajar HTML, CSS, JavaScript, dan Python dari dasar hingga bisa membuat project sederhana.',
                'kategori' => 'Digital',
                'jenjang' => 'SMP',
                'durasi' => '1 Tahun',
                'gambar' => 'program/coding.jpg',
            ],
            [
                'nama_program' => 'Robotik & IoT',
                'deskripsi' => 'Merakit dan memprogram robot sederhana menggunakan Arduino dan sensor.',
                'kategori' => 'Digital',
                'jenjang' => 'SMA',
                'durasi' => '6 Bulan',
                'gambar' => 'program/robotik.jpg',
            ],
            [
                'nama_program' => 'Bahasa Arab Intensif',
                'deskripsi' => 'Pembelajaran bahasa Arab aktif dengan metode komunikatif dan praktik harian.',
                'kategori' => 'Bahasa',
                'jenjang' => 'SMP',
                'durasi' => '1 Tahun',
                'gambar' => 'program/arab.jpg',
            ],
            [
                'nama_program' => 'Bahasa Inggris Digital',
                'deskripsi' => 'Kursus bahasa Inggris dengan native speaker dan platform pembelajaran online.',
                'kategori' => 'Bahasa',
                'jenjang' => 'SMA',
                'durasi' => '1 Tahun',
                'gambar' => 'program/inggris.jpg',
            ],
            [
                'nama_program' => 'Desain Grafis & Multimedia',
                'deskripsi' => 'Belajar Photoshop, Illustrator, dan video editing untuk industri kreatif digital.',
                'kategori' => 'Digital',
                'jenjang' => 'SMA',
                'durasi' => '6 Bulan',
                'gambar' => 'program/desain.jpg',
            ],
            [
                'nama_program' => 'Matematika Sains Olimpiade',
                'deskripsi' => 'Persiapan olimpiade sains nasional bidang matematika, fisika, dan biologi.',
                'kategori' => 'Akademik',
                'jenjang' => 'SMA',
                'durasi' => '1 Tahun',
                'gambar' => 'program/matematika.jpg',
            ],
            [
                'nama_program' => 'Kajian Kitab Kuning',
                'deskripsi' => 'Kajian kitab klasik (fiqih, aqidah, akhlak) dengan metode sorogan dan bandongan.',
                'kategori' => 'Tahfidz',
                'jenjang' => 'SMP',
                'durasi' => '3 Tahun',
                'gambar' => 'program/kitab.jpg',
            ],
            [
                'nama_program' => 'Kewirausahaan Digital',
                'deskripsi' => 'Belajar bisnis online, marketing digital, dan membangun startup sejak dini.',
                'kategori' => 'Digital',
                'jenjang' => 'SMA',
                'durasi' => '6 Bulan',
                'gambar' => 'program/wirausaha.jpg',
            ],
            [
                'nama_program' => 'Public Speaking & Dakwah',
                'deskripsi' => 'Melatih kemampuan berbicara di depan umum, MC, dan dakwah digital.',
                'kategori' => 'Akademik',
                'jenjang' => 'SMP',
                'durasi' => '1 Tahun',
                'gambar' => 'program/dakwah.jpg',
            ],
        ];

        foreach ($programs as $program) {
            Program::query()->updateOrCreate(
                ['nama_program' => $program['nama_program']],
                $program,
            );
        }
    }
}
