<?php

namespace App\Actions\User;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Hash;

class CreateUserAction
{
    /**
     * Create a new user account.
     */
    public function execute(User $actor, array $data): User
    {
        if (! $actor->can('create', User::class)) {
            throw new AuthorizationException('Hanya administrator yang dapat membuat akun pengguna baru.');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'] instanceof UserRole ? $data['role'] : UserRole::from($data['role']),
            'tipe_akun' => $data['tipe_akun'] instanceof AccountType ? $data['tipe_akun'] : AccountType::from($data['tipe_akun']),
            'kelas_atau_mapel' => $data['kelas_atau_mapel'] ?? null,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : true,
            'email_verified_at' => now(),
        ]);

        AuditLogger::log('user.created', $user, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'tipe_akun' => $user->tipe_akun->value,
            'is_active' => $user->is_active,
        ], $actor);

        return $user;
    }
}
