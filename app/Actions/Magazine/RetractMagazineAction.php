<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Models\Magazine;
use App\Models\ReviewLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RetractMagazineAction
{
    /**
     * Retract pending magazine back to draft by contributor.
     */
    public function execute(User $user, Magazine $magazine): Magazine
    {
        if ($magazine->status !== ContentStatus::Pending) {
            throw ValidationException::withMessages([
                'status' => 'Hanya majalah berstatus pending yang dapat ditarik kembali.',
            ]);
        }

        return DB::transaction(function () use ($user, $magazine) {
            $fromStatus = $magazine->status;

            $magazine->status = ContentStatus::Draft;
            $magazine->save();

            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Draft,
                'note' => 'Penulis menarik kembali kiriman majalah ke status draf.',
            ]);

            AuditLogger::log(
                'magazine.retracted',
                $magazine,
                ['title' => $magazine->title],
                $user
            );

            return $magazine;
        });
    }
}
