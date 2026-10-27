<?php

namespace App\Actions\AcademicPeriod;

use App\Models\AcademicPeriod;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

class SaveAcademicPeriodAction
{
    /**
     * Create or update academic period.
     */
    public function execute(User $actor, array $data, ?AcademicPeriod $period = null): AcademicPeriod
    {
        return DB::transaction(function () use ($actor, $data, $period) {
            $isNew = $period === null;
            $period = $period ?? new AcademicPeriod;

            $isActive = (bool) ($data['is_active'] ?? false);

            // If this period is marked active, deactivate other periods
            if ($isActive) {
                AcademicPeriod::where('id', '!=', $period->id ?? 0)
                    ->update(['is_active' => false]);
            }

            $period->name = $data['name'];
            $period->is_active = $isActive;
            $period->save();

            AuditLogger::log(
                $isNew ? 'academic_period.created' : 'academic_period.updated',
                $period,
                ['name' => $period->name, 'is_active' => $period->is_active],
                $actor
            );

            return $period;
        });
    }
}
