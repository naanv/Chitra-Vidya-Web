<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Models\Magazine;
use App\Models\ReviewLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\ImageProcessor;
use App\Services\PdfProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublishMagazineDirectlyAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor,
        protected ImageProcessor $imageProcessor
    ) {}

    /**
     * Publish magazine directly by editor or admin.
     */
    public function execute(User $user, array $data, ?Magazine $magazine = null): Magazine
    {
        return DB::transaction(function () use ($user, $data, $magazine) {
            $isNew = $magazine === null;
            $magazine = $magazine ?? new Magazine;

            $fromStatus = $magazine->status ?? ContentStatus::Draft;

            if ($isNew) {
                $magazine->user_id = $user->id;
                $magazine->conversion_status = ConversionStatus::Queued;
            }

            // Slug locked once published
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
            $magazine->originality_confirmed_at = $magazine->originality_confirmed_at ?? now();
            $magazine->status = ContentStatus::Published;
            $magazine->published_at = $data['published_at'] ?? now();
            $magazine->reviewed_by = $user->id;
            $magazine->reviewed_at = now();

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
                    'pdf_file' => 'Berkas PDF majalah wajib diunggah sebelum diterbitkan.',
                ]);
            }

            $magazine->save();

            // Convert and publish pages
            if ($hasNewPdf || $magazine->conversion_status !== ConversionStatus::Done) {
                // Synchronous convert if publishing directly or dispatch job
                $pages = $this->pdfProcessor->convert($magazine);
                if (! empty($pages)) {
                    $this->pdfProcessor->publishPages($magazine);
                }
            } else {
                $this->pdfProcessor->publishPages($magazine);
            }

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Published,
                'note' => 'Majalah diterbitkan langsung oleh redaksi/admin.',
            ]);

            // Record audit log
            AuditLogger::log(
                $isNew ? 'magazine.created_and_published' : 'magazine.published_directly',
                $magazine,
                ['title' => $magazine->title, 'edition' => $magazine->edition],
                $user
            );

            return $magazine;
        });
    }
}
