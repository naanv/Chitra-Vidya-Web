<?php

namespace App\Actions\Member;

use App\Models\Member;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

class DeleteMemberAction
{
    /**
     * Delete a member.
     */
    public function execute(User $actor, Member $member): void
    {
        DB::transaction(function () use ($actor, $member) {
            AuditLogger::log(
                'member.deleted',
                $member,
                ['name' => $member->full_name, 'group' => $member->group->value],
                $actor
            );

            $member->delete();
        });
    }
}
