<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_valid_xml_with_published_content(): void
    {
        $author = User::factory()->create();
        $category = Category::create([
            'name' => 'Berita Sekolah',
            'slug' => 'berita-sekolah',
            'type' => CategoryType::Berita,
        ]);

        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Berita Utama Sekolah',
            'slug' => 'berita-utama-sekolah',
            'body' => '<p>Konten berita utama</p>',
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);

        Magazine::create([
            'user_id' => $author->id,
            'publisher' => 'jurnalistik',
            'title' => 'Majalah Edisi Perdana',
            'slug' => 'majalah-edisi-perdana',
            'pdf_path' => 'magazines/dummy.pdf',
            'page_count' => 10,
            'file_size' => 1024,
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $this->assertStringContainsString('<loc>'.url('/berita/berita-utama-sekolah').'</loc>', $response->getContent());
        $this->assertStringContainsString('<loc>'.url('/majalah/majalah-edisi-perdana').'</loc>', $response->getContent());
    }

    public function test_rss_feed_returns_valid_rss_xml_with_articles(): void
    {
        $author = User::factory()->create(['name' => 'Wartawan Muda']);
        $category = Category::create([
            'name' => 'Prestasi',
            'slug' => 'prestasi',
            'type' => CategoryType::Berita,
        ]);

        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Juara Lomba Menulis',
            'slug' => 'juara-lomba-menulis',
            'excerpt' => 'Siswa kami meraih juara 1.',
            'body' => '<p>Deskripsi lomba</p>',
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);

        $response = $this->get('/rss.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8');
        $this->assertStringContainsString('<title>Juara Lomba Menulis</title>', $response->getContent());
        $this->assertStringContainsString('<category>Prestasi</category>', $response->getContent());

        // Alias /feed
        $feedResponse = $this->get('/feed');
        $feedResponse->assertStatus(200);
    }

    public function test_article_page_renders_seo_meta_tags_and_structured_data(): void
    {
        $author = User::factory()->create(['name' => 'Redaktur Utama']);
        $category = Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
            'type' => CategoryType::Berita,
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Peringatan Hari Guru Nasional',
            'slug' => 'peringatan-hari-guru-nasional',
            'excerpt' => 'Kemeriahan hari guru di sekolah.',
            'body' => '<p>Upacara dan apresiasi untuk para guru.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);

        $response = $this->get(route('articles.show', $article->slug));

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="'.url('/berita/'.$article->slug).'">', false);
        $response->assertSee('<meta property="og:type" content="article">', false);
        $response->assertSee('"@type": "NewsArticle"', false);
        $response->assertSee('"headline": "Peringatan Hari Guru Nasional"', false);
    }
}
