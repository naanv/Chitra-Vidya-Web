<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Enums\UserRole;
use App\Jobs\ConvertPdfToWebpJob;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\PendingSubmissionNotification;
use App\Services\AuditLogger;
use App\Services\ImageProcessor;
use App\Services\PdfProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmitMagazineAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor,
        protected ImageProcessor $imageProcessor
    ) {}

    /**
     * Submit magazine for editorial review.
     */
    public function execute(User $user, array $data, ?Magazine $magazine = null): Magazine
    {
        // 1. Quota check for contributors (max 1 pending magazine)
        if ($user->isKontributor()) {
            $currentPending = $user->pendingMagazinesCount();
            $isEditingCurrentPending = $magazine && $magazine->status === ContentStatus::Pending;

            if ($currentPending >= 1 && ! $isEditingCurrentPending) {
                throw ValidationException::withMessages([
                    'title' => 'Anda telah mencapai batas maksimal kuota 1 majalah dalam status peninjauan (pending).',
                ]);
            }
        }

        return DB::transaction(function () use ($user, $data, $magazine) {
            $isNew = $magazine === null;
            $magazine = $magazine ?? new Magazine;

            $fromStatus = $magazine->status ?? ContentStatus::Draft;

            if ($isNew) {
                $magazine->user_id = $user->id;
                $magazine->conversion_status = ConversionStatus::Queued;
            }

            // Generate or update slug if not published
            if ($magazine->status !== ContentStatus::Published) {
                $slugBase = Str::slug($data['title']);
                $uniqueSlug = $slugBase;
                $count = 1;
                while (Magazine::where('slug', $uniqueSlug)->where('id', '!=', $magazine->id ?? 0)->exists()) {
                    $uniqueSlug = "{$slugBase}-{$count}";
                    $count++;
                }
                $magazine->slug = $uniqueSlug;
            }

            $magazine->title = $data['title'];
            $magazine->edition = $data['edition'];
            $magazine->category_id = $data['category_id'];

            // Resolve publisher_id
            $publisherId = $this->resolvePublisherId($data, $magazine);
            $magazine->publisher_id = $publisherId;

            $magazine->description = $data['description'];
            $magazine->credit = $data['credit'] ?? null;
            $magazine->allow_download = (bool) ($data['allow_download'] ?? false);
            $magazine->originality_confirmed_at = now();
            $magazine->status = ContentStatus::Pending;

            // Handle cover image
            if (isset($data['cover_image']) && $data['cover_image'] instanceof UploadedFile) {
                $coverPath = $this->imageProcessor->processAndStore(
                    $data['cover_image'],
                    'magazines/covers',
                    1200,
                    85
                );
                $magazine->cover_image = $coverPath;
            }

            $hasNewPdf = false;
            // Handle PDF file upload
            if (isset($data['pdf_file']) && $data['pdf_file'] instanceof UploadedFile) {
                $pdfRelativePath = $this->pdfProcessor->storeUploadedPdf($data['pdf_file']);
                $magazine->pdf_path = $pdfRelativePath;
                $magazine->pdf_size = $data['pdf_file']->getSize();
                $magazine->page_count = $this->pdfProcessor->getPageCount(
                    storage_path('app/private/'.$pdfRelativePath)
                );
                $magazine->conversion_status = ConversionStatus::Queued;
                $hasNewPdf = true;
            }

            if (empty($magazine->pdf_path)) {
                throw ValidationException::withMessages([
                    'pdf_file' => 'Berkas PDF majalah wajib diunggah sebelum dikirim.',
                ]);
            }

            $magazine->save();

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Pending,
                'note' => 'Majalah dikirimkan untuk ditinjau redaksi.',
            ]);

            AuditLogger::log('magazine.submitted', $magazine, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Pending->value,
                'publisher_id' => $publisherId,
            ], $user);

            // Notify Editors for assigned publisher or Admins if publisher has no editors
            $targetEditors = User::where('role', UserRole::Editor)
                ->where('is_active', true)
                ->whereHas('publishers', fn ($q) => $q->where('publishers.id', $publisherId))
                ->get();

            if ($targetEditors->isEmpty()) {
                $recipients = User::where('role', UserRole::Admin)
                    ->where('is_active', true)
                    ->get();
            } else {
                $recipients = $targetEditors;
            }

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new PendingSubmissionNotification($magazine, $user));
            }

            if ($hasNewPdf) {
                ConvertPdfToWebpJob::dispatch($magazine);
            }

            return $magazine;
        });
    }

    protected function resolvePublisherId(array $data, ?Magazine $magazine): int
    {
        if ($magazine && in_array($magazine->status, [ContentStatus::Pending, ContentStatus::Published])) {
            return $magazine->publisher_id;
        }

        if (! empty($data['publisher_id'])) {
            return (int) $data['publisher_id'];
        }

        if (! empty($data['publisher'])) {
            if (is_numeric($data['publisher'])) {
                return (int) $data['publisher'];
            }
            $pubId = Publisher::where('slug', $data['publisher'])->value('id');
            if ($pubId) {
                return (int) $pubId;
            }
        }

        if ($magazine && $magazine->publisher_id) {
            return $magazine->publisher_id;
        }

        return (int) (Publisher::where('slug', 'umum')->value('id') ?? Publisher::value('id') ?? 1);
    }
}
