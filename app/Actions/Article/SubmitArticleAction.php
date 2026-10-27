<?php

namespace App\Actions\Article;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\PendingSubmissionNotification;
use App\Services\AuditLogger;
use App\Services\HtmlSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmitArticleAction
{
    public function __construct(
        protected HtmlSanitizer $sanitizer
    ) {}

    public function execute(User $author, array $data, ?Article $article = null): Article
    {
        return DB::transaction(function () use ($author, $data, $article) {
            // Check quota for contributors
            if (! $author->canSubmitArticle()) {
                throw ValidationException::withMessages([
                    'quota' => 'Batas kuota kiriman pending tercapai (maksimal 3 artikel). Tunggu editor meninjau kiriman Anda sebelumnya.',
                ]);
            }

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

            $attributes = [
                'user_id' => $article ? $article->user_id : $author->id,
                'category_id' => $data['category_id'],
                'publisher' => $data['publisher'],
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $data['excerpt'],
                'body' => $cleanBody,
                'featured_image' => $data['featured_image'] ?? ($article?->featured_image),
                'featured_alt' => $data['featured_alt'] ?? null,
                'featured_credit' => $data['featured_credit'] ?? null,
                'sources' => $data['sources'] ?? null,
                'status' => ContentStatus::Pending,
                'originality_confirmed_at' => now(),
            ];

            if ($article) {
                $article->update($attributes);
            } else {
                $article = Article::create($attributes);
            }

            // Record review log
            ReviewLog::create([
                'actor_id' => $author->id,
                'reviewable_type' => 'article',
                'reviewable_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Pending,
                'note' => 'Diajukan oleh penulis ke antrean review redaksi.',
                'created_at' => now(),
            ]);

            AuditLogger::log('article.submitted', $article, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Pending->value,
            ], $author);

            // Notify Editors and Admins of pending submission
            $editors = User::whereIn('role', [UserRole::Editor, UserRole::Admin])
                ->where('is_active', true)
                ->get();
            if ($editors->isNotEmpty()) {
                Notification::send($editors, new PendingSubmissionNotification($article, $author));
            }

            return $article;
        });
    }
}
