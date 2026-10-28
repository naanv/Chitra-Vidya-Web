<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\ReviewLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublisherWorkflowAndAccessTest extends TestCase
{
    use RefreshDatabase;

    protected Publisher $chitraVidya;

    protected Publisher $osis;

    protected Publisher $umum;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chitraVidya = Publisher::firstOrCreate(
            ['slug' => 'jurnalistik'],
            ['name' => 'Chitra Vidya', 'sort_order' => 1, 'is_active' => true]
        );

        $this->osis = Publisher::firstOrCreate(
            ['slug' => 'osis'],
            ['name' => 'OSIS TJ STAR', 'sort_order' => 2, 'is_active' => true]
        );

        $this->umum = Publisher::firstOrCreate(
            ['slug' => 'umum'],
            ['name' => 'Umum', 'sort_order' => 3, 'is_active' => true]
        );

        $this->category = Category::create([
            'name' => 'Berita Sekolah',
            'slug' => 'berita-sekolah',
            'type' => 'berita',
            'sort_order' => 1,
        ]);
    }

    public function test_contributor_draft_defaults_to_umum_publisher(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.articles.store'), [
            'action' => 'draft',
            'title' => 'Draf Berita Pertama',
        ]);

        $response->assertRedirect();
        $article = Article::where('title', 'Draf Berita Pertama')->first();
        $this->assertNotNull($article);
        $this->assertEquals($this->umum->id, $article->publisher_id);
    }

    public function test_publisher_is_locked_after_submission_contributor_cannot_change_it(): void
    {
        $contributor = User::factory()->create();

        // Create pending article submitted to Chitra Vidya
        $article = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->chitraVidya->id,
            'title' => 'Artikel Menunggu Review',
            'slug' => 'artikel-menunggu-review',
            'status' => ContentStatus::Pending,
        ]);

        // Contributor attempts to update publisher while pending
        $response = $this->actingAs($contributor)->put(route('dashboard.articles.update', $article), [
            'action' => 'draft',
            'title' => 'Artikel Menunggu Review Diubah',
            'publisher_id' => $this->osis->id,
        ]);

        // Form request catches the locked publisher and returns error
        $response->assertSessionHasErrors('publisher_id');

        // Policy also denies updating pending articles directly
        $this->assertFalse($contributor->can('update', $article));

        $article->refresh();
        $this->assertEquals($this->chitraVidya->id, $article->publisher_id);
    }

    public function test_contributor_can_retract_to_draft_and_then_change_publisher(): void
    {
        $contributor = User::factory()->create();

        $article = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->chitraVidya->id,
            'title' => 'Artikel Ditarik ke Draf',
            'slug' => 'artikel-ditarik-ke-draf',
            'status' => ContentStatus::Pending,
        ]);

        // Retract to draft
        $retractResponse = $this->actingAs($contributor)->post(route('dashboard.articles.retract', $article));
        $retractResponse->assertRedirect();

        $article->refresh();
        $this->assertEquals(ContentStatus::Draft, $article->status);

        // Now contributor can update publisher
        $updateResponse = $this->actingAs($contributor)->put(route('dashboard.articles.update', $article), [
            'action' => 'draft',
            'title' => 'Artikel Ditarik ke Draf',
            'publisher_id' => $this->osis->id,
        ]);

        $updateResponse->assertRedirect();
        $article->refresh();
        $this->assertEquals($this->osis->id, $article->publisher_id);
    }

    public function test_editor_can_only_review_assigned_publisher_content(): void
    {
        $editorCv = User::factory()->editor()->create();
        $editorCv->publishers()->sync([$this->chitraVidya->id]);

        $editorOsis = User::factory()->editor()->create();
        $editorOsis->publishers()->sync([$this->osis->id]);

        $contributor = User::factory()->create();

        $articleCv = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->chitraVidya->id,
            'title' => 'Naskah Khusus CV',
            'slug' => 'naskah-khusus-cv',
            'status' => ContentStatus::Pending,
        ]);

        $articleOsis = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->osis->id,
            'title' => 'Naskah Khusus OSIS',
            'slug' => 'naskah-khusus-osis',
            'status' => ContentStatus::Pending,
        ]);

        // Editor CV can view and review CV article
        $this->actingAs($editorCv)
            ->get(route('dashboard.review.article', $articleCv))
            ->assertStatus(200);

        // Editor CV is FORBIDDEN from viewing or reviewing OSIS article
        $this->actingAs($editorCv)
            ->get(route('dashboard.review.article', $articleOsis))
            ->assertForbidden();

        // Editor OSIS can view and review OSIS article
        $this->actingAs($editorOsis)
            ->get(route('dashboard.review.article', $articleOsis))
            ->assertStatus(200);

        // Editor OSIS is FORBIDDEN from CV article
        $this->actingAs($editorOsis)
            ->get(route('dashboard.review.article', $articleCv))
            ->assertForbidden();
    }

    public function test_publisher_without_editor_enters_admin_review_queue(): void
    {
        // Umum publisher currently has no assigned editors
        $this->assertEquals(0, $this->umum->editors()->count());

        $admin = User::factory()->admin()->create();
        $editorCv = User::factory()->editor()->create();
        $editorCv->publishers()->sync([$this->chitraVidya->id]);

        $contributor = User::factory()->create();
        $articleUmum = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->umum->id,
            'title' => 'Tulisan Mandiri Siswa',
            'slug' => 'tulisan-mandiri-siswa',
            'status' => ContentStatus::Pending,
        ]);

        // Editor CV cannot review Umum article
        $this->actingAs($editorCv)
            ->get(route('dashboard.review.article', $articleUmum))
            ->assertForbidden();

        // Admin CAN review Umum article
        $this->actingAs($admin)
            ->get(route('dashboard.review.article', $articleUmum))
            ->assertStatus(200);

        // Admin sees it in the queue
        $queueResponse = $this->actingAs($admin)->get(route('dashboard.review.index'));
        $queueResponse->assertStatus(200);
        $queueResponse->assertSeeText('Tulisan Mandiri Siswa');
    }

    public function test_editor_or_admin_can_transfer_publisher_with_mandatory_note(): void
    {
        $admin = User::factory()->admin()->create();
        $contributor = User::factory()->create();

        $article = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->osis->id,
            'title' => 'Liputan OSIS Ingin Dipindah',
            'slug' => 'liputan-osis-ingin-dipindah',
            'status' => ContentStatus::Pending,
        ]);

        // Transfer fails without note
        $failResponse = $this->actingAs($admin)->post(route('dashboard.review.article.transfer', $article), [
            'publisher_id' => $this->chitraVidya->id,
            'note' => '',
        ]);
        $failResponse->assertSessionHasErrors('note');

        // Transfer succeeds with valid note
        $successResponse = $this->actingAs($admin)->post(route('dashboard.review.article.transfer', $article), [
            'publisher_id' => $this->chitraVidya->id,
            'note' => 'Konten ini lebih sesuai diterbitkan oleh redaksi Chitra Vidya.',
        ]);

        $successResponse->assertRedirect(route('dashboard.review.index'));

        $article->refresh();
        $this->assertEquals($this->chitraVidya->id, $article->publisher_id);
        $this->assertEquals(ContentStatus::Pending, $article->status);

        // Check review_logs
        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $article->id,
            'reviewable_type' => 'article',
            'actor_id' => $admin->id,
            'to_status' => ContentStatus::Pending->value,
        ]);

        $latestLog = ReviewLog::where('reviewable_id', $article->id)->latest('created_at')->first();
        $this->assertStringContainsString('Pindah Penerbit', $latestLog->note);
        $this->assertStringContainsString('Chitra Vidya', $latestLog->note);
    }

    public function test_public_publisher_page_renders_cleanly(): void
    {
        $article = Article::create([
            'user_id' => User::factory()->create()->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->chitraVidya->id,
            'title' => 'Kabar Terbit Chitra Vidya',
            'slug' => 'kabar-terbit-chitra-vidya',
            'excerpt' => 'Cuplikan terbitan.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('publishers.show', $this->chitraVidya->slug));
        $response->assertStatus(200);
        $response->assertSeeText('Chitra Vidya');
        $response->assertSeeText('Kabar Terbit Chitra Vidya');
    }

    public function test_migration_down_rollback_safely_maps_umum_to_jurnalistik(): void
    {
        // Create an article with publisher Umum
        $contributor = User::factory()->create();
        $article = Article::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'publisher_id' => $this->umum->id,
            'title' => 'Artikel Penerbit Umum Rollback',
            'slug' => 'artikel-penerbit-umum-rollback',
            'status' => ContentStatus::Draft,
        ]);

        // Execute rollback of the latest migration
        $this->artisan('migrate:rollback', ['--step' => 1])->assertExitCode(0);

        // Verify the database after rollback: publisher column should exist and value mapped to 'jurnalistik'
        $rawArticle = DB::table('articles')->where('id', $article->id)->first();
        $this->assertNotNull($rawArticle);
        $this->assertEquals('jurnalistik', $rawArticle->publisher);

        // Re-run migration so subsequent tests continue with current schema
        $this->artisan('migrate')->assertExitCode(0);
    }
}
