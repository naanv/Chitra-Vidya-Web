<?php

namespace App\Actions\User;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;

class ToggleUserActiveAction
{
    /**
     * Toggle active status enforcing last active admin protection.
     */
    public function execute(User $actor, User $target): User
    {
        if (! $actor->can('toggleActive', $target)) {
            throw new AuthorizationException('Tidak dapat menonaktifkan admin aktif terakhir.');
        }

        $newStatus = ! $target->is_active;

        $target->forceFill([
            'is_active' => $newStatus,
        ])->save();

        AuditLogger::log('user.status_toggled', $target, [
            'is_active' => $newStatus,
        ], $actor);

        return $target;
    }
}
