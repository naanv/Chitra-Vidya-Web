<?php

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(?User $user, Article $article): bool
    {
        // Publicly viewable if published
        if ($article->status === ContentStatus::Published) {
            return true;
        }

        if (! $user) {
            return false;
        }

        // Author can view their own content in any state
        if ($user->id === $article->user_id) {
            return true;
        }

        // Admin can view all
        if ($user->isAdmin()) {
            return true;
        }

        // Editor can only view if assigned to the content's publisher
        if ($user->isEditor()) {
            return $user->canManagePublisher($article->publisher_id);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Article $article): bool
    {
        // Admin can edit any article
        if ($user->isAdmin()) {
            return true;
        }

        // Editor can edit content of their assigned publisher
        if ($user->isEditor()) {
            return $user->canManagePublisher($article->publisher_id);
        }

        // Contributor rules:
        if ($user->id !== $article->user_id) {
            return false;
        }

        // Contributor CANNOT edit published articles (PRD requirement)
        if ($article->status === ContentStatus::Published) {
            return false;
        }

        // Contributor CANNOT edit pending articles without retracting first
        if ($article->status === ContentStatus::Pending) {
            return false;
        }

        // Allowed for Draft, RevisionRequested, Rejected
        return in_array($article->status, [
            ContentStatus::Draft,
            ContentStatus::RevisionRequested,
            ContentStatus::Rejected,
        ]);
    }

    public function retract(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && $article->status === ContentStatus::Pending;
    }

    public function review(User $user, Article $article): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($article->publisher_id);
        }

        return false;
    }

    public function transferPublisher(User $user, Article $article): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($article->publisher_id);
        }

        return false;
    }

    public function delete(User $user, Article $article): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($article->publisher_id);
        }

        if ($user->id !== $article->user_id) {
            return false;
        }

        // Contributor can only delete non-published, non-pending articles
        return in_array($article->status, [
            ContentStatus::Draft,
            ContentStatus::RevisionRequested,
            ContentStatus::Rejected,
        ]);
    }
}
