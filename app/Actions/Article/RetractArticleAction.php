<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\ReviewLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RetractArticleAction
{
    public function execute(User $author, Article $article): Article
    {
        if ($article->status !== ContentStatus::Pending) {
            throw new InvalidArgumentException('Hanya artikel dalam status pending yang dapat ditarik kembali ke draft.');
        }

        return DB::transaction(function () use ($author, $article) {
            $fromStatus = $article->status;

            $article->update([
                'status' => ContentStatus::Draft,
            ]);

            ReviewLog::create([
                'actor_id' => $author->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Draft,
                'note' => 'Ditarik kembali dari antrean review oleh penulis.',
                'created_at' => now(),
            ]);

            AuditLogger::log('article.retracted', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Draft->value,
            ], $author);

            return $article;
        });
    }
}
