<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.programs.index', [
            'programs' => Program::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:100'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['gambar'] = $this->storeImage($validated['gambar']);
        Program::query()->create($validated);

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:100'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $program->gambar;

        if (isset($validated['gambar'])) {
            $validated['gambar'] = $this->storeImage($validated['gambar']);
        }

        $program->update($validated);

        if (isset($validated['gambar']) && str_starts_with($oldImage, 'program_images/')) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $image = $program->gambar;
        $program->delete();

        if (str_starts_with($image, 'program_images/')) {
            $this->deleteImage($image);
        }

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil dihapus.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('program_images', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gambar program gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar program lama gagal dihapus.');
        }
    }
}
