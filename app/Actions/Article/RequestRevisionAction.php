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

class RequestRevisionAction
{
    public function execute(User $reviewer, Article $article, string $note): Article
    {
        if (empty(trim($note))) {
            throw new InvalidArgumentException('Catatan revisi wajib diisi oleh editor.');
        }

        return DB::transaction(function () use ($reviewer, $article, $note) {
            $fromStatus = $article->status;

            $article->update([
                'status' => ContentStatus::RevisionRequested,
                'correction_note' => $note,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            ReviewLog::create([
                'actor_id' => $reviewer->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::RevisionRequested,
                'note' => $note,
                'created_at' => now(),
            ]);

            AuditLogger::log('article.revision_requested', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::RevisionRequested->value,
                'note' => $note,
            ], $reviewer);

            if ($article->user) {
                $article->user->notify(new ContentStatusChangedNotification($article, ContentStatus::RevisionRequested, $note));
            }

            return $article;
        });
    }
}
