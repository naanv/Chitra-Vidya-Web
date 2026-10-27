<?php

namespace App\Actions\Member;

use App\Enums\MemberGroup;
use App\Models\AcademicPeriod;
use App\Models\Member;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CopyPeriodMembersAction
{
    /**
     * Copy OSIS and Jurnalistik members from source period to target period.
     *
     * @return int Number of copied members
     */
    public function execute(User $actor, AcademicPeriod $sourcePeriod, AcademicPeriod $targetPeriod): int
    {
        if ($sourcePeriod->id === $targetPeriod->id) {
            throw ValidationException::withMessages([
                'source_period_id' => 'Periode asal dan periode tujuan tidak boleh sama.',
            ]);
        }

        return DB::transaction(function () use ($actor, $sourcePeriod, $targetPeriod) {
            $sourceMembers = Member::where('period_id', $sourcePeriod->id)
                ->whereIn('group', [MemberGroup::Osis->value, MemberGroup::Jurnalistik->value])
                ->get();

            $copiedCount = 0;

            foreach ($sourceMembers as $source) {
                // Check if identical member already exists in target period
                $exists = Member::where('period_id', $targetPeriod->id)
                    ->where('full_name', $source->full_name)
                    ->where('group', $source->group)
                    ->exists();

                if (! $exists) {
                    Member::create([
                        'period_id' => $targetPeriod->id,
                        'unit_id' => $source->unit_id,
                        'group' => $source->group,
                        'nickname' => $source->nickname,
                        'full_name' => $source->full_name,
                        'photo' => $source->photo,
                        'subject_or_position' => $source->subject_or_position,
                        'role_title' => $source->role_title,
                        'founder_batch' => $source->founder_batch,
                        'sort_order' => $source->sort_order,
                        'is_visible' => $source->is_visible,
                    ]);
                    $copiedCount++;
                }
            }

            AuditLogger::log(
                'period.members_copied',
                $targetPeriod,
                [
                    'source_period' => $sourcePeriod->name,
                    'target_period' => $targetPeriod->name,
                    'copied_count' => $copiedCount,
                ],
                $actor
            );

            return $copiedCount;
        });
    }
}
