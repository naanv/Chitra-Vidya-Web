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

class RequestRevisionMagazineAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor
    ) {}

    /**
     * Request revisions on magazine with mandatory note.
     */
    public function execute(User $reviewer, Magazine $magazine, string $note): Magazine
    {
        $note = trim($note);
        if (empty($note)) {
            throw ValidationException::withMessages([
                'note' => 'Catatan revisi wajib diisi oleh redaksi.',
            ]);
        }

        return DB::transaction(function () use ($reviewer, $magazine, $note) {
            $fromStatus = $magazine->status;

            $magazine->status = ContentStatus::RevisionRequested;
            $magazine->save();

            // Unpublish pages if they were published
            $this->pdfProcessor->unpublishPages($magazine);

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $reviewer->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::RevisionRequested,
                'note' => $note,
            ]);

            // Record audit log
            AuditLogger::log(
                'magazine.revision_requested',
                $magazine,
                ['title' => $magazine->title, 'note' => $note],
                $reviewer
            );

            if ($magazine->user) {
                $magazine->user->notify(new ContentStatusChangedNotification($magazine, ContentStatus::RevisionRequested, $note));
            }

            return $magazine;
        });
    }
}
