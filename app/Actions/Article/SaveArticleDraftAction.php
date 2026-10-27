<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Enums\Publisher;
use App\Models\Article;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\HtmlSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveArticleDraftAction
{
    public function __construct(
        protected HtmlSanitizer $sanitizer
    ) {}

    public function execute(User $author, array $data, ?Article $article = null): Article
    {
        return DB::transaction(function () use ($author, $data, $article) {
            $title = trim($data['title']);

            // Unique slug generation (only if slug doesn't exist or article not published)
            if (! $article || ! $article->slug) {
                $baseSlug = Str::slug($title);
                $slug = $baseSlug;
                $counter = 1;
                while (Article::where('slug', $slug)->when($article, fn ($q) => $q->where('id', '!=', $article->id))->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
            } else {
                // Keep locked slug if already published once
                $slug = ($article->status === ContentStatus::Published) ? $article->slug : Str::slug($title);
            }

            $cleanBody = isset($data['body']) ? $this->sanitizer->clean($data['body']) : null;

            $attributes = [
                'user_id' => $article ? $article->user_id : $author->id,
                'category_id' => $data['category_id'] ?? null,
                'publisher' => $data['publisher'] ?? Publisher::Jurnalistik->value,
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $data['excerpt'] ?? null,
                'body' => $cleanBody,
                'featured_image' => $data['featured_image'] ?? ($article?->featured_image),
                'featured_alt' => $data['featured_alt'] ?? null,
                'featured_credit' => $data['featured_credit'] ?? null,
                'sources' => $data['sources'] ?? null,
                'status' => ContentStatus::Draft,
            ];

            if ($article) {
                $article->update($attributes);
                $actionType = 'article.draft_updated';
            } else {
                $article = Article::create($attributes);
                $actionType = 'article.draft_created';
            }

            AuditLogger::log($actionType, $article, ['title' => $article->title], $author);

            return $article;
        });
    }
}
