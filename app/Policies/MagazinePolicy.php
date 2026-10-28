<?php

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Models\Magazine;
use App\Models\User;

class MagazinePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Magazine $magazine): bool
    {
        if ($magazine->status === ContentStatus::Published) {
            return true;
        }

        if (! $user) {
            return false;
        }

        if ($user->id === $magazine->user_id) {
            return true;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($magazine->publisher_id);
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Magazine $magazine): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($magazine->publisher_id);
        }

        if ($user->id !== $magazine->user_id) {
            return false;
        }

        // Contributors can only update draft or revision
        return in_array($magazine->status, [ContentStatus::Draft, ContentStatus::RevisionRequested]);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Magazine $magazine): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($magazine->publisher_id);
        }

        if ($user->id !== $magazine->user_id) {
            return false;
        }

        return in_array($magazine->status, [ContentStatus::Draft, ContentStatus::RevisionRequested]);
    }

    /**
     * Determine whether the user can retract a pending magazine to draft.
     */
    public function retract(User $user, Magazine $magazine): bool
    {
        return $user->id === $magazine->user_id && $magazine->status === ContentStatus::Pending;
    }

    /**
     * Determine whether the user can review (approve/revision/reject).
     */
    public function review(User $user, Magazine $magazine): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($magazine->publisher_id);
        }

        return false;
    }

    /**
     * Determine whether the user can transfer publisher.
     */
    public function transferPublisher(User $user, Magazine $magazine): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return $user->canManagePublisher($magazine->publisher_id);
        }

        return false;
    }

    /**
     * Determine whether the user or guest can download the PDF file.
     */
    public function download(?User $user, Magazine $magazine): bool
    {
        $isAuthorOrStaff = $user && ($user->id === $magazine->user_id || $user->isEditor() || $user->isAdmin());

        if ($isAuthorOrStaff) {
            return true;
        }

        return $magazine->status === ContentStatus::Published && $magazine->allow_download;
    }
}
