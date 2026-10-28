<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Jobs\ConvertPdfToWebpJob;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Models\ReviewLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\ImageProcessor;
use App\Services\PdfProcessor;
use Carbon\Carbon;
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

            // Resolve publisher_id
            $publisherId = $this->resolvePublisherId($data, $magazine, $user);
            $magazine->publisher_id = $publisherId;

            $magazine->description = $data['description'];
            $magazine->credit = $data['credit'] ?? null;
            $magazine->allow_download = (bool) ($data['allow_download'] ?? false);
            $magazine->originality_confirmed_at = $magazine->originality_confirmed_at ?? now();
            $magazine->reviewed_by = $user->id;
            $magazine->reviewed_at = now();
            $magazine->published_at = ! empty($data['published_at']) ? Carbon::parse($data['published_at']) : now();
            $magazine->status = ContentStatus::Published;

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

            // Record review log
            ReviewLog::create([
                'reviewable_type' => 'magazine',
                'reviewable_id' => $magazine->id,
                'actor_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Published,
                'note' => 'Majalah diterbitkan langsung oleh editor/admin.',
            ]);

            AuditLogger::log('magazine.published_directly', $magazine, [
                'from' => $fromStatus->value,
                'to' => ContentStatus::Published->value,
                'publisher_id' => $publisherId,
            ], $user);

            if ($hasNewPdf) {
                ConvertPdfToWebpJob::dispatch($magazine);
            }

            return $magazine;
        });
    }

    protected function resolvePublisherId(array $data, ?Magazine $magazine, User $user): int
    {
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

        if ($user->isEditor() && $user->publishers()->exists()) {
            return (int) $user->publishers()->first()->id;
        }

        return (int) (Publisher::where('slug', 'umum')->value('id') ?? Publisher::value('id') ?? 1);
    }
}
