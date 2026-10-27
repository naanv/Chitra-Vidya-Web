<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\Publisher;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->category = Category::create([
            'name' => 'Kegiatan Sekolah',
            'slug' => 'kegiatan-sekolah',
            'type' => 'berita',
        ]);
    }

    public function test_contributor_can_save_article_draft_with_only_title(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'draft',
            'title' => 'Judul Draft Baru',
        ]);

        $response->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseHas('articles', [
            'title' => 'Judul Draft Baru',
            'user_id' => $contributor->id,
            'status' => ContentStatus::Draft->value,
        ]);
    }

    public function test_draft_validation_fails_if_title_is_less_than_3_characters(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'draft',
            'title' => 'AB',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_submission_requires_all_mandatory_fields(): void
    {
        $contributor = User::factory()->create();

        // Submit without category, excerpt, body, image, originality
        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'submit',
            'title' => 'Judul Lengkap Yang Valid',
        ]);

        $response->assertSessionHasErrors([
            'category_id',
            'publisher',
            'excerpt',
            'body',
            'featured_image',
            'originality_confirmed',
        ]);
    }

    public function test_contributor_can_submit_article_when_all_fields_valid(): void
    {
        $contributor = User::factory()->create();
        $file = $this->fakeImage('liputan.png');

        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'submit',
            'title' => 'Liputan Kegiatan Lustrum SMK',
            'category_id' => $this->category->id,
            'publisher' => Publisher::Jurnalistik->value,
            'excerpt' => 'Ringkasan berita yang informatif dan lengkap mengenai kegiatan.',
            'body' => '<p>Isi berita lengkap liputan kegiatan sekolah di SMK Pariwisata Triatma Jaya.</p>',
            'featured_image' => $file,
            'featured_alt' => 'Suasana perayaan lustrum sekolah',
            'originality_confirmed' => '1',
        ]);

        $response->assertRedirect(route('dashboard.articles.index'));

        $article = Article::where('title', 'Liputan Kegiatan Lustrum SMK')->first();
        $this->assertNotNull($article);
        $this->assertEquals(ContentStatus::Pending, $article->status);
        $this->assertNotNull($article->featured_image);

        // Verify review log recorded
        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $article->id,
            'reviewable_type' => 'article',
            'to_status' => ContentStatus::Pending->value,
            'actor_id' => $contributor->id,
        ]);
    }

    public function test_contributor_cannot_exceed_pending_quota_of_three(): void
    {
        $contributor = User::factory()->create();

        // Create 3 pending articles for this contributor
        for ($i = 1; $i <= 3; $i++) {
            Article::create([
                'user_id' => $contributor->id,
                'title' => "Artikel Pending {$i}",
                'slug' => "artikel-pending-{$i}",
                'status' => ContentStatus::Pending,
                'publisher' => 'jurnalistik',
            ]);
        }

        $this->assertEquals(3, $contributor->pendingArticlesCount());

        $file = $this->fakeImage('liputan4.png');
        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'submit',
            'title' => 'Artikel Keempat Yang Ditolak Kuota',
            'category_id' => $this->category->id,
            'publisher' => Publisher::Jurnalistik->value,
            'excerpt' => 'Ringkasan berita keempat yang harus ditolak.',
            'body' => '<p>Isi berita keempat yang melebihi kuota 3 pending.</p>',
            'featured_image' => $file,
            'featured_alt' => 'Foto liputan',
            'originality_confirmed' => '1',
        ]);

        $response->assertSessionHasErrors('quota');
        $this->assertDatabaseMissing('articles', [
            'title' => 'Artikel Keempat Yang Ditolak Kuota',
        ]);
    }

    public function test_contributor_cannot_edit_published_article(): void
    {
        $contributor = User::factory()->create();
        $article = Article::create([
            'user_id' => $contributor->id,
            'title' => 'Berita Sudah Terbit',
            'slug' => 'berita-sudah-terbit',
            'status' => ContentStatus::Published,
            'publisher' => 'jurnalistik',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($contributor)->put(route('dashboard.articles.update', $article), [
            'action' => 'draft',
            'title' => 'Mencoba Mengubah Judul Terbit',
        ]);

        $response->assertStatus(403);
    }

    public function test_contributor_can_retract_pending_article_to_draft(): void
    {
        $contributor = User::factory()->create();
        $article = Article::create([
            'user_id' => $contributor->id,
            'title' => 'Berita Dalam Antrean',
            'slug' => 'berita-dalam-antrean',
            'status' => ContentStatus::Pending,
            'publisher' => 'jurnalistik',
        ]);

        $response = $this->actingAs($contributor)->post(route('dashboard.articles.retract', $article));

        $response->assertRedirect();
        $article->refresh();
        $this->assertEquals(ContentStatus::Draft, $article->status);

        // Verify review log records retraction
        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $article->id,
            'from_status' => ContentStatus::Pending->value,
            'to_status' => ContentStatus::Draft->value,
        ]);
    }

    public function test_html_purifier_cleans_xss_scripts_from_body(): void
    {
        $sanitizer = app(HtmlSanitizer::class);
        $malicious = '<p>Paragraf normal</p><script>alert("XSS Attack");</script><b onmouseover="alert(1)">Teks Tebal</b>';

        $clean = $sanitizer->clean($malicious);

        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('alert(', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
        $this->assertStringContainsString('<p>Paragraf normal</p>', $clean);
        $this->assertStringContainsString('<b>Teks Tebal</b>', $clean);
    }

    public function test_html_purifier_preserves_figures_and_normalizes_local_storage_urls(): void
    {
        $sanitizer = app(HtmlSanitizer::class);
        $dirty = '<figure class="my-4"><img src="http://localhost/storage/media/test.png" alt="Foto" class="rounded"><figcaption class="text-xs">Keterangan</figcaption></figure>';

        $clean = $sanitizer->clean($dirty);

        $this->assertStringContainsString('<figure class="my-4">', $clean);
        $this->assertStringContainsString('src="/storage/media/test.png"', $clean);
        $this->assertStringContainsString('<figcaption class="text-xs">Keterangan</figcaption>', $clean);
    }
}
