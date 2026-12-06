<?php

namespace Database\Seeders;

use App\Models\SiteProfile;
use Illuminate\Database\Seeder;

class SiteProfileSeeder extends Seeder
{
    public function run(): void
    {
        SiteProfile::query()->updateOrCreate(
            ['nama_sekolah' => 'Sekolah Islam Digital Bintaro'],
            [
                'tagline' => 'Membangun generasi Qurani yang melek teknologi',
                'deskripsi' => 'Sekolah Islam Digital Bintaro adalah lembaga pendidikan Islam modern yang memadukan kurikulum pesantren dengan teknologi digital.',
                'visi' => 'Menjadi sekolah Islam terdepan yang melahirkan generasi Qurani, berakhlak mulia, dan siap menghadapi perkembangan teknologi serta tantangan masa depan.',
                'misi' => "Menyelenggarakan pendidikan tahfidz Al-Quran yang berkualitas.\nMengembangkan keterampilan digital dan kemampuan berpikir kreatif.\nMembentuk karakter Islami melalui pembiasaan dan keteladanan.\nMenyiapkan siswa agar percaya diri berkontribusi di tingkat global.",
                'alamat' => null,
                'telepon' => null,
                'email' => null,
                'logo' => null,
            ],
        );
    }
}
