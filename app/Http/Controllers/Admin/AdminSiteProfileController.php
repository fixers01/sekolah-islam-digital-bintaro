<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminSiteProfileController extends Controller
{
    public function edit(): View
    {
        $profile = SiteProfile::query()->firstOrCreate(['id' => 1], [
            'nama_sekolah' => 'Sekolah Islam Digital Bintaro',
            'tagline' => 'Membangun generasi Qurani yang melek teknologi',
            'deskripsi' => 'Sekolah Islam Digital Bintaro adalah lembaga pendidikan Islam modern yang memadukan kurikulum pesantren dengan teknologi digital.',
            'visi' => 'Menjadi sekolah Islam terdepan yang melahirkan generasi Qurani, berakhlak mulia, dan siap menghadapi perkembangan teknologi serta tantangan masa depan.',
            'misi' => "Menyelenggarakan pendidikan tahfidz Al-Quran yang berkualitas.\nMengembangkan keterampilan digital dan kemampuan berpikir kreatif.\nMembentuk karakter Islami melalui pembiasaan dan keteladanan.\nMenyiapkan siswa agar percaya diri berkontribusi di tingkat global.",
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'visi' => ['required', 'string', 'max:5000'],
            'misi' => ['required', 'string', 'max:5000'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = SiteProfile::query()->firstOrCreate(['id' => 1]);
        $oldLogo = $profile->logo;

        if (isset($validated['logo'])) {
            $validated['logo'] = $this->storeImage($validated['logo']);
        }

        $profile->update($validated);

        if (isset($validated['logo']) && $oldLogo !== null) {
            $this->deleteImage($oldLogo);
        }

        return redirect()->route('admin.profile.edit')->with('status', 'Profil sekolah berhasil diperbarui.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('profile_images', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Logo profil gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Logo profil lama gagal dihapus.');
        }
    }
}
