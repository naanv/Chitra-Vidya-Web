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

class ApproveMagazineAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor
    ) {}

    /**
     * Approve magazine for publication.
     */
    public function execute(User $reviewer, Magazine $magazine, ?string $note = null): Magazine
    {
        return DB::transaction(function () use ($reviewer, $magazine, $note) {
            $fromStatus = $magazine->status;

            $magazine->status = ContentStatus::Published;
            $magazine->published_at = now();
            $magazine->reviewed_by = $reviewer->id;
            $magazine->reviewed_at = now();
            $magazine->save();

            // Copy WebP pages to public disk for public reading
            $this->pdfProcessor->publishPages($magazine);

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $reviewer->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Published,
                'note' => $note ?? 'Majalah disetujui dan diterbitkan.',
            ]);

            // Record audit log
            AuditLogger::log(
                'magazine.approved',
                $magazine,
                ['title' => $magazine->title, 'edition' => $magazine->edition, 'note' => $note],
                $reviewer
            );

            if ($magazine->user) {
                $magazine->user->notify(new ContentStatusChangedNotification($magazine, ContentStatus::Published, $note));
            }

            return $magazine;
        });
    }
}
