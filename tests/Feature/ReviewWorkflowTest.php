<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $author;

    protected User $editor;

    protected Article $article;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Prestasi Siswa',
            'slug' => 'prestasi-siswa',
            'type' => 'berita',
        ]);

        $this->author = User::factory()->create();
        $this->editor = User::factory()->editor()->create();

        $this->article = Article::create([
            'user_id' => $this->author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Juara 1 LKS Pariwisata Tingkat Provinsi',
            'slug' => 'juara-1-lks-pariwisata',
            'excerpt' => 'Siswa SMK Pariwisata Triatma Jaya meraih juara 1.',
            'body' => '<p>Deskripsi kemenangan lomba LKS pariwisata.</p>',
            'status' => ContentStatus::Pending,
            'originality_confirmed_at' => now(),
        ]);

        $this->editor->publishers()->sync([$this->article->publisher_id]);
    }

    public function test_editor_can_approve_article(): void
    {
        $response = $this->actingAs($this->editor)->post(route('dashboard.review.article.submit', $this->article), [
            'decision' => 'approve',
            'note' => 'Karya sangat baik, disetujui untuk terbit.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));

        $this->article->refresh();
        $this->assertEquals(ContentStatus::Published, $this->article->status);
        $this->assertEquals($this->editor->id, $this->article->reviewed_by);
        $this->assertNotNull($this->article->published_at);

        // Check Review Log
        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $this->article->id,
            'reviewable_type' => 'article',
            'actor_id' => $this->editor->id,
            'from_status' => ContentStatus::Pending->value,
            'to_status' => ContentStatus::Published->value,
            'note' => 'Karya sangat baik, disetujui untuk terbit.',
        ]);
    }

    public function test_editor_can_request_revision_with_note(): void
    {
        $response = $this->actingAs($this->editor)->post(route('dashboard.review.article.submit', $this->article), [
            'decision' => 'revision',
            'note' => 'Mohon tambahkan kutipan wawancara dari guru pembina lomba.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));

        $this->article->refresh();
        $this->assertEquals(ContentStatus::RevisionRequested, $this->article->status);
        $this->assertEquals('Mohon tambahkan kutipan wawancara dari guru pembina lomba.', $this->article->correction_note);

        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $this->article->id,
            'to_status' => ContentStatus::RevisionRequested->value,
            'note' => 'Mohon tambahkan kutipan wawancara dari guru pembina lomba.',
        ]);
    }

    public function test_revision_fails_if_note_is_missing(): void
    {
        $response = $this->actingAs($this->editor)->post(route('dashboard.review.article.submit', $this->article), [
            'decision' => 'revision',
            'note' => '',
        ]);

        $response->assertSessionHasErrors('note');
        $this->article->refresh();
        $this->assertEquals(ContentStatus::Pending, $this->article->status);
    }

    public function test_editor_can_reject_article_with_reason(): void
    {
        $response = $this->actingAs($this->editor)->post(route('dashboard.review.article.submit', $this->article), [
            'decision' => 'reject',
            'note' => 'Artikel tidak sesuai dengan pedoman publikasi sekolah.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));

        $this->article->refresh();
        $this->assertEquals(ContentStatus::Rejected, $this->article->status);
    }

    public function test_contributor_cannot_review_articles(): void
    {
        $response = $this->actingAs($this->author)->post(route('dashboard.review.article.submit', $this->article), [
            'decision' => 'approve',
        ]);

        $response->assertStatus(403);
    }
}
