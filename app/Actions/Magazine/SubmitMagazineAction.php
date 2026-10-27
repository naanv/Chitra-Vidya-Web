<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Enums\UserRole;
use App\Jobs\ConvertPdfToWebpJob;
use App\Models\Magazine;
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
            $magazine->publisher = $data['publisher'];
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

            // Record audit log
            AuditLogger::log(
                $isNew ? 'magazine.created_and_submitted' : 'magazine.submitted',
                $magazine,
                ['title' => $magazine->title, 'edition' => $magazine->edition]
            );

            if ($hasNewPdf || $magazine->conversion_status !== ConversionStatus::Done) {
                ConvertPdfToWebpJob::dispatch($magazine);
            }

            // Notify editors and admins
            $editors = User::whereIn('role', [UserRole::Editor, UserRole::Admin])
                ->where('is_active', true)
                ->get();
            if ($editors->isNotEmpty()) {
                Notification::send($editors, new PendingSubmissionNotification($magazine, $user));
            }

            return $magazine;
        });
    }
}
