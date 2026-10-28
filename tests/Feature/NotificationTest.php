<?php

namespace Tests\Feature;

use App\Actions\Article\ApproveArticleAction;
use App\Actions\Article\RejectArticleAction;
use App\Actions\Article\RequestRevisionAction;
use App\Actions\Article\SubmitArticleAction;
use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use App\Notifications\ContentStatusChangedNotification;
use App\Notifications\PendingSubmissionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editors_receive_notification_when_contributor_submits_article(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $pub = Publisher::firstOrCreate(['slug' => 'jurnalistik'], ['name' => 'Chitra Vidya', 'sort_order' => 1, 'is_active' => true]);
        $editor->publishers()->sync([$pub->id]);

        $category = Category::create([
            'name' => 'Karya Siswa',
            'slug' => 'karya-siswa',
            'type' => CategoryType::Berita,
        ]);

        $action = app(SubmitArticleAction::class);
        $article = $action->execute($author, [
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Puisi Tentang Sekolah',
            'excerpt' => 'Karya puisi oleh siswa.',
            'body' => '<p>Larik demi larik indah tertulis.</p>',
        ]);

        Notification::assertSentTo([$editor, $admin], PendingSubmissionNotification::class, function ($notification) use ($article) {
            return $notification->content->id === $article->id;
        });
    }

    public function test_author_receives_notification_when_article_is_approved(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $category = Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
            'type' => CategoryType::Berita,
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Liputan Kegiatan OSIS',
            'slug' => 'liputan-kegiatan-osis',
            'body' => '<p>Kegiatan berjalan lancar.</p>',
            'status' => ContentStatus::Pending,
        ]);

        $action = app(ApproveArticleAction::class);
        $action->execute($editor, $article, 'Artikel sudah sesuai kaidah jurnalistik.');

        Notification::assertSentTo($author, ContentStatusChangedNotification::class, function ($notification) {
            return $notification->newStatus === ContentStatus::Published;
        });
    }

    public function test_author_receives_notification_when_revision_is_requested(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $category = Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
            'type' => CategoryType::Berita,
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Liputan Wawancara',
            'slug' => 'liputan-wawancara',
            'body' => '<p>Isi wawancara.</p>',
            'status' => ContentStatus::Pending,
        ]);

        $action = app(RequestRevisionAction::class);
        $action->execute($editor, $article, 'Tolong tambahkan kutipan narasumber.');

        Notification::assertSentTo($author, ContentStatusChangedNotification::class, function ($notification) {
            return $notification->newStatus === ContentStatus::RevisionRequested && $notification->note === 'Tolong tambahkan kutipan narasumber.';
        });
    }

    public function test_author_receives_notification_when_article_is_rejected(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $category = Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
            'type' => CategoryType::Berita,
        ]);

        $article = Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'jurnalistik',
            'title' => 'Artikel Tidak Sesuai',
            'slug' => 'artikel-tidak-sesuai',
            'body' => '<p>Konten tidak relevan.</p>',
            'status' => ContentStatus::Pending,
        ]);

        $action = app(RejectArticleAction::class);
        $action->execute($editor, $article, 'Tidak sesuai dengan kriteria redaksi.');

        Notification::assertSentTo($author, ContentStatusChangedNotification::class, function ($notification) {
            return $notification->newStatus === ContentStatus::Rejected;
        });
    }
}
