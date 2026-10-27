<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_view_published_articles_list(): void
    {
        $author = User::factory()->create();
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum', 'type' => 'berita']);

        $published = Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Berita Terbit Publik 1',
            'slug' => 'berita-terbit-publik-1',
            'excerpt' => 'Ringkasan berita terbit.',
            'body' => '<p>Isi berita terbit.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $draft = Article::create([
            'user_id' => $author->id,
            'title' => 'Berita Draf Rahasia',
            'slug' => 'berita-draf-rahasia',
            'status' => ContentStatus::Draft,
            'publisher' => 'jurnalistik',
        ]);

        $response = $this->get(route('articles.index'));

        $response->assertStatus(200);
        $response->assertSeeText('Berita Terbit Publik 1');
        $response->assertDontSeeText('Berita Draf Rahasia');
    }

    public function test_reading_published_article_increments_view_count(): void
    {
        $author = User::factory()->create();
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Membaca Artikel Ini',
            'slug' => 'membaca-artikel-ini',
            'status' => ContentStatus::Published,
            'publisher' => 'jurnalistik',
            'published_at' => now()->subDay(),
            'view_count' => 0,
            'body' => '<p>Konten artikel.</p>',
        ]);

        $response = $this->get(route('articles.show', $article->slug));

        $response->assertStatus(200);
        $response->assertSeeText('Membaca Artikel Ini');

        $article->refresh();
        $this->assertEquals(1, $article->view_count);
    }

    public function test_guest_cannot_view_unpublished_article(): void
    {
        $author = User::factory()->create();
        $draft = Article::create([
            'user_id' => $author->id,
            'title' => 'Draft Tersembunyi',
            'slug' => 'draft-tersembunyi',
            'status' => ContentStatus::Draft,
            'publisher' => 'jurnalistik',
            'body' => '<p>Rahasia.</p>',
        ]);

        $response = $this->get(route('articles.show', $draft->slug));

        $response->assertStatus(403);
    }

    public function test_filter_by_publisher_works(): void
    {
        $author = User::factory()->create();

        Article::create([
            'user_id' => $author->id,
            'title' => 'Liputan Khusus Tim Jurnalistik',
            'slug' => 'liputan-khusus-jurnalistik',
            'status' => ContentStatus::Published,
            'publisher' => 'jurnalistik',
            'published_at' => now(),
        ]);

        Article::create([
            'user_id' => $author->id,
            'title' => 'Program Kerja OSIS TJ STAR',
            'slug' => 'program-kerja-osis',
            'status' => ContentStatus::Published,
            'publisher' => 'osis',
            'published_at' => now(),
        ]);

        $response = $this->get(route('articles.index', ['publisher' => 'osis']));

        $response->assertStatus(200);
        $response->assertSeeText('Program Kerja OSIS TJ STAR');
        $response->assertDontSeeText('Liputan Khusus Tim Jurnalistik');
    }
}
