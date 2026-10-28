<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Publisher;
use App\Models\ReviewLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\HtmlSanitizer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublishDirectlyAction
{
    public function __construct(
        protected HtmlSanitizer $sanitizer
    ) {}

    public function execute(User $author, array $data, ?Article $article = null): Article
    {
        return DB::transaction(function () use ($author, $data, $article) {
            $title = trim($data['title']);

            if (! $article || ! $article->slug) {
                $baseSlug = Str::slug($title);
                $slug = $baseSlug;
                $counter = 1;
                while (Article::where('slug', $slug)->when($article, fn ($q) => $q->where('id', '!=', $article->id))->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
            } else {
                $slug = $article->slug;
            }

            $fromStatus = $article ? $article->status : ContentStatus::Draft;
            $cleanBody = $this->sanitizer->clean($data['body'] ?? '');
            $publishedAt = ! empty($data['published_at']) ? Carbon::parse($data['published_at']) : now();

            $publisherId = $this->resolvePublisherId($data, $article, $author);

            $attributes = [
                'user_id' => $article ? $article->user_id : $author->id,
                'category_id' => $data['category_id'],
                'publisher_id' => $publisherId,
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $data['excerpt'],
                'body' => $cleanBody,
                'featured_image' => $data['featured_image'] ?? ($article?->featured_image),
                'featured_alt' => $data['featured_alt'] ?? null,
                'featured_credit' => $data['featured_credit'] ?? null,
                'sources' => $data['sources'] ?? null,
                'status' => ContentStatus::Published,
                'originality_confirmed_at' => now(),
                'reviewed_by' => $author->id,
                'reviewed_at' => now(),
                'published_at' => $publishedAt,
                'is_pinned' => ! empty($data['is_pinned']),
            ];

            if ($article) {
                $article->update($attributes);
            } else {
                $article = Article::create($attributes);
            }

            ReviewLog::create([
                'actor_id' => $author->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Published,
                'note' => 'Diterbitkan langsung oleh editor/admin.',
                'created_at' => now(),
            ]);

            AuditLogger::log('article.published_directly', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Published->value,
                'publisher_id' => $publisherId,
            ], $author);

            return $article;
        });
    }

    protected function resolvePublisherId(array $data, ?Article $article, User $author): int
    {
        if (! empty($data['publisher_id'])) {
            return (int) $data['publisher_id'];
        }

        if (! empty($data['publisher'])) {
            if (is_numeric($data['publisher'])) {
                return (int) $data['publisher'];
            }
            $pubId = Publisher::where('slug', $data['publisher'])->value('id');
            if ($pubId) {
                return (int) $pubId;
            }
        }

        if ($article && $article->publisher_id) {
            return $article->publisher_id;
        }

        // If editor, default to assigned publisher if available
        if ($author->isEditor() && $author->publishers()->exists()) {
            return (int) $author->publishers()->first()->id;
        }

        return (int) (Publisher::where('slug', 'umum')->value('id') ?? Publisher::value('id') ?? 1);
    }
}
