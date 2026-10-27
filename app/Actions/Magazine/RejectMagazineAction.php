<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Models\Magazine;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\ContentStatusChangedNotification;
use App\Services\AuditLogger;
use App\Services\PdfProcessor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectMagazineAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor
    ) {}

    /**
     * Reject magazine submission with mandatory reason.
     */
    public function execute(User $reviewer, Magazine $magazine, string $reason): Magazine
    {
        $reason = trim($reason);
        if (empty($reason)) {
            throw ValidationException::withMessages([
                'note' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($reviewer, $magazine, $reason) {
            $fromStatus = $magazine->status;

            $magazine->status = ContentStatus::Rejected;
            $magazine->save();

            // Unpublish pages if they were published
            $this->pdfProcessor->unpublishPages($magazine);

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $reviewer->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Rejected,
                'note' => $reason,
            ]);

            // Record audit log
            AuditLogger::log(
                'magazine.rejected',
                $magazine,
                ['title' => $magazine->title, 'reason' => $reason],
                $reviewer
            );

            if ($magazine->user) {
                $magazine->user->notify(new ContentStatusChangedNotification($magazine, ContentStatus::Rejected, $reason));
            }

            return $magazine;
        });
    }
}
