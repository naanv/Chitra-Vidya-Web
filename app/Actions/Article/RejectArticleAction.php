<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\ContentStatusChangedNotification;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RejectArticleAction
{
    public function execute(User $reviewer, Article $article, string $reason): Article
    {
        if (empty(trim($reason))) {
            throw new InvalidArgumentException('Alasan penolakan artikel wajib diisi oleh editor.');
        }

        return DB::transaction(function () use ($reviewer, $article, $reason) {
            $fromStatus = $article->status;

            $article->update([
                'status' => ContentStatus::Rejected,
                'correction_note' => $reason,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            ReviewLog::create([
                'actor_id' => $reviewer->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Rejected,
                'note' => $reason,
                'created_at' => now(),
            ]);

            AuditLogger::log('article.rejected', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Rejected->value,
                'reason' => $reason,
            ], $reviewer);

            if ($article->user) {
                $article->user->notify(new ContentStatusChangedNotification($article, ContentStatus::Rejected, $reason));
            }

            return $article;
        });
    }
}
