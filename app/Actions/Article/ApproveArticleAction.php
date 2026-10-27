<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\ContentStatusChangedNotification;
use App\Services\AuditLogger;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ApproveArticleAction
{
    public function execute(User $reviewer, Article $article, ?string $note = null, ?string $publishedAt = null): Article
    {
        return DB::transaction(function () use ($reviewer, $article, $note, $publishedAt) {
            $fromStatus = $article->status;

            $article->update([
                'status' => ContentStatus::Published,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'published_at' => $publishedAt ? Carbon::parse($publishedAt) : now(),
            ]);

            ReviewLog::create([
                'actor_id' => $reviewer->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Published,
                'note' => $note ?: 'Disetujui dan diterbitkan oleh editor.',
                'created_at' => now(),
            ]);

            AuditLogger::log('article.approved', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Published->value,
                'reviewer' => $reviewer->name,
            ], $reviewer);

            if ($article->user) {
                $article->user->notify(new ContentStatusChangedNotification($article, ContentStatus::Published, $note));
            }

            return $article;
        });
    }
}
