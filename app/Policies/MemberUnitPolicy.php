<?php

namespace App\Policies;

use App\Models\MemberUnit;
use App\Models\User;

class MemberUnitPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, MemberUnit $unit): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, MemberUnit $unit): bool
    {
        return $user->isAdmin();
    }
}
