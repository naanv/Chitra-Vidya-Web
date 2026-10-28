<?php

namespace App\Actions\User;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class DeleteUserAction
{
    /**
     * Delete user account enforcing policy and relational integrity.
     */
    public function execute(User $actor, User $target): void
    {
        if (! $actor->can('delete', $target)) {
            if ($actor->id === $target->id) {
                throw new AuthorizationException('Anda tidak dapat menghapus akun Anda sendiri melalui panel ini.');
            }
            throw new AuthorizationException('Tidak dapat menghapus akun ini atau admin aktif terakhir.');
        }

        // Relational safety check: PRD restricts deleting users who authored articles/magazines/media/review notes
        if ($target->articles()->exists() || $target->magazines()->exists() || $target->mediaFiles()->exists() || $target->reviewLogs()->exists()) {
            throw ValidationException::withMessages([
                'user' => 'Pengguna ini tidak dapat dihapus karena memiliki riwayat konten (artikel/majalah/media/catatan review). Silakan nonaktifkan akun sebagai gantinya.',
            ]);
        }

        $targetId = $target->id;
        $targetName = $target->name;
        $targetEmail = $target->email;

        $target->delete();

        AuditLogger::log('user.deleted', null, [
            'user_id' => $targetId,
            'name' => $targetName,
            'email' => $targetEmail,
        ], $actor);
    }
}
