<?php

namespace App\Actions\MemberUnit;

use App\Enums\UnitGroup;
use App\Models\MemberUnit;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

class SaveMemberUnitAction
{
    /**
     * Create or update member unit (Bidang OSIS / Divisi Jurnalistik).
     */
    public function execute(User $actor, array $data, ?MemberUnit $unit = null): MemberUnit
    {
        return DB::transaction(function () use ($actor, $data, $unit) {
            $isNew = $unit === null;
            $unit = $unit ?? new MemberUnit;

            $unit->group = $data['group'] instanceof UnitGroup ? $data['group'] : UnitGroup::from($data['group']);
            $unit->number = (int) $data['number'];
            $unit->name = $data['name'];
            $unit->save();

            AuditLogger::log(
                $isNew ? 'member_unit.created' : 'member_unit.updated',
                $unit,
                ['group' => $unit->group->value, 'number' => $unit->number, 'name' => $unit->name],
                $actor
            );

            return $unit;
        });
    }
}
