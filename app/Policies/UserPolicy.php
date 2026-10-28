<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any users list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create users.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the specific user.
     */
    public function view(User $user, User $target): bool
    {
        return $user->isAdmin() || $user->id === $target->id;
    }

    /**
     * Determine whether the user can update the target user.
     */
    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() || $user->id === $target->id;
    }

    /**
     * Determine whether the user can update the target user's role.
     */
    public function updateRole(User $user, User $target, UserRole|string $newRole): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        $newRoleEnum = $newRole instanceof UserRole ? $newRole : UserRole::from($newRole);

        // If target is currently admin, and being demoted to non-admin:
        if ($target->isAdmin() && ! $newRoleEnum->isAdmin()) {
            $activeAdminCount = User::where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return false; // Cannot demote the last active admin
            }
        }

        return true;
    }

    /**
     * Determine whether the user can toggle activation on target user.
     */
    public function toggleActive(User $user, User $target): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        // Cannot deactivate the last active admin
        if ($target->isAdmin() && $target->is_active) {
            $activeAdminCount = User::where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * Determine whether the user can delete the target user.
     */
    public function delete(User $user, User $target): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        // Admin cannot delete their own account via user management
        if ($user->id === $target->id) {
            return false;
        }

        // Admin cannot delete the last active admin
        if ($target->isAdmin()) {
            $activeAdminCount = User::where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return false;
            }
        }

        return true;
    }
}
