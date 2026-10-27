<?php

namespace App\Actions\Magazine;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Jobs\ConvertPdfToWebpJob;
use App\Models\Magazine;
use App\Models\User;
use App\Services\ImageProcessor;
use App\Services\PdfProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaveMagazineDraftAction
{
    public function __construct(
        protected PdfProcessor $pdfProcessor,
        protected ImageProcessor $imageProcessor
    ) {}

    /**
     * Save magazine as draft with lenient validation (only title required).
     */
    public function execute(User $user, array $data, ?Magazine $magazine = null): Magazine
    {
        $title = trim($data['title'] ?? '');
        if (mb_strlen($title) < 3) {
            throw ValidationException::withMessages([
                'title' => 'Judul draf majalah minimal 3 karakter.',
            ]);
        }

        return DB::transaction(function () use ($user, $data, $magazine, $title) {
            $isNew = $magazine === null;
            $magazine = $magazine ?? new Magazine;

            if ($isNew) {
                $magazine->user_id = $user->id;
                $magazine->status = ContentStatus::Draft;
                $magazine->conversion_status = ConversionStatus::Queued;
                $slugBase = Str::slug($title);
                $uniqueSlug = $slugBase;
                $count = 1;
                while (Magazine::where('slug', $uniqueSlug)->exists()) {
                    $uniqueSlug = "{$slugBase}-{$count}";
                    $count++;
                }
                $magazine->slug = $uniqueSlug;
            }

            $magazine->title = $title;
            if (isset($data['edition'])) {
                $magazine->edition = $data['edition'];
            }
            if (! empty($data['category_id'])) {
                $magazine->category_id = $data['category_id'];
            }
            if (! empty($data['publisher'])) {
                $magazine->publisher = $data['publisher'];
            }
            if (isset($data['description'])) {
                $magazine->description = $data['description'];
            }
            if (isset($data['credit'])) {
                $magazine->credit = $data['credit'];
            }
            if (isset($data['allow_download'])) {
                $magazine->allow_download = (bool) $data['allow_download'];
            }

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

            $magazine->save();

            if ($hasNewPdf) {
                ConvertPdfToWebpJob::dispatch($magazine);
            }

            return $magazine;
        });
    }
}
