<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class AdminArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:articles,slug'],
            'ringkasan' => ['required', 'string', 'max:500'],
            'konten' => ['required', 'string', 'max:50000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);

        if (isset($validated['gambar'])) {
            $validated['gambar'] = $this->storeImage($validated['gambar']);
        }

        $validated['published_at'] = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? now())
            : null;

        Article::query()->create($validated);

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('articles', 'slug')->ignore($article)],
            'ringkasan' => ['required', 'string', 'max:500'],
            'konten' => ['required', 'string', 'max:50000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);

        $oldImage = $article->gambar;

        if (isset($validated['gambar'])) {
            $validated['gambar'] = $this->storeImage($validated['gambar']);
        }

        $validated['published_at'] = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? $article->published_at ?? now())
            : null;

        $article->update($validated);

        if (isset($validated['gambar']) && $oldImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $image = $article->gambar;
        $article->delete();

        if ($image !== null) {
            $this->deleteImage($image);
        }

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil dihapus.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('article_images', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gambar berita gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar berita lama gagal dihapus.');
        }
    }
}
