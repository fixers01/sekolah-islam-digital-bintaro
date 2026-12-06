<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_article_creation_form(): void
    {
        $admin = User::factory()->create();

        $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('Tambah Berita')
            ->assertSee('name="konten"', false);
    }

    public function test_admin_can_publish_an_article_and_public_pages_escape_its_content(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->withSession(['admin_id' => $admin->id])
            ->post(route('admin.articles.store'), [
                'judul' => 'Kegiatan Sekolah',
                'slug' => 'kegiatan-sekolah',
                'ringkasan' => 'Kabar terbaru dari sekolah.',
                'konten' => '<script>alert("xss")</script>',
                'gambar' => UploadedFile::fake()->createWithContent(
                    'berita.png',
                    file_get_contents(public_path('program/logo.png')),
                ),
                'status' => 'published',
            ]);

        $response->assertRedirect(route('admin.articles.index'));
        $article = Article::query()->where('slug', 'kegiatan-sekolah')->firstOrFail();
        $this->assertModelExists($article);
        $this->assertSame('published', $article->status);
        Storage::disk('public')->assertExists($article->gambar);

        $publicResponse = $this->get(route('berita.show', $article->slug));

        $publicResponse->assertOk()
            ->assertSee('Kegiatan Sekolah')
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_public_article_images_use_relative_urls_and_stream_from_storage(): void
    {
        $imagePath = 'article_images/school-logo.png';
        $imageContents = file_get_contents(public_path('program/logo.png'));

        $article = Article::query()->create([
            'judul' => 'Kegiatan Sekolah',
            'slug' => 'kegiatan-sekolah',
            'ringkasan' => 'Kabar terbaru dari sekolah.',
            'konten' => 'Kegiatan sekolah berlangsung dengan baik.',
            'gambar' => $imagePath,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/berita/'.$article->slug)
            ->assertOk()
            ->assertSee('src="/media/'.$imagePath.'"', false);

        Storage::fake('public');
        Storage::disk('public')->put($imagePath, $imageContents);

        $this->get('/media/'.$imagePath)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertStreamedContent($imageContents);
    }

    public function test_public_media_route_returns_not_found_for_missing_files(): void
    {
        Storage::fake('public');

        $this->get('/media/article_images/missing.png')->assertNotFound();
    }

    public function test_draft_articles_are_not_visible_to_public(): void
    {
        $article = Article::query()->create([
            'judul' => 'Berita Draft',
            'slug' => 'berita-draft',
            'ringkasan' => 'Belum diterbitkan.',
            'konten' => 'Konten internal.',
            'status' => 'draft',
        ]);

        $this->get(route('berita.show', $article->slug))->assertNotFound();
        $this->get(route('berita.index'))->assertDontSee('Berita Draft');
    }

    public function test_article_validation_rejects_a_duplicate_slug(): void
    {
        $admin = User::factory()->create();
        Article::query()->create([
            'judul' => 'Berita Lama',
            'slug' => 'berita-sama',
            'ringkasan' => 'Ringkasan lama.',
            'konten' => 'Konten lama.',
            'status' => 'draft',
        ]);

        $response = $this->withSession(['admin_id' => $admin->id])
            ->post(route('admin.articles.store'), [
                'judul' => 'Berita Baru',
                'slug' => 'berita-sama',
                'ringkasan' => 'Ringkasan baru.',
                'konten' => 'Konten baru.',
                'status' => 'draft',
            ]);

        $response->assertSessionHasErrors(['slug']);
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_admin_can_update_and_delete_an_article(): void
    {
        $admin = User::factory()->create();
        $article = Article::query()->create([
            'judul' => 'Berita Lama',
            'slug' => 'berita-lama',
            'ringkasan' => 'Ringkasan lama.',
            'konten' => 'Konten lama.',
            'status' => 'draft',
        ]);

        $updateResponse = $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.articles.update', $article), [
                'judul' => 'Berita Baru',
                'slug' => 'berita-baru',
                'ringkasan' => 'Ringkasan baru.',
                'konten' => 'Konten baru.',
                'status' => 'published',
            ]);

        $updateResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'judul' => 'Berita Baru',
            'slug' => 'berita-baru',
            'status' => 'published',
        ]);

        $deleteResponse = $this->delete(route('admin.articles.destroy', $article));

        $deleteResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }
}
