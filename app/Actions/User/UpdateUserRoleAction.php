<?php

namespace App\Actions\User;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;

class UpdateUserRoleAction
{
    /**
     * Update user role enforcing last active admin protection.
     */
    public function execute(User $actor, User $target, UserRole $newRole): User
    {
        if (! $actor->can('updateRole', [$target, $newRole])) {
            throw new AuthorizationException('Tidak dapat mengubah peran admin aktif terakhir.');
        }

        $oldRole = $target->role;

        $target->forceFill([
            'role' => $newRole,
        ])->save();

        AuditLogger::log('user.role_updated', $target, [
            'old_role' => $oldRole->value,
            'new_role' => $newRole->value,
        ], $actor);

        return $target;
    }
}
