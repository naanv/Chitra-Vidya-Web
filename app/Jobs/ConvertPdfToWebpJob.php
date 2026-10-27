<?php

namespace App\Jobs;

use App\Models\Magazine;
use App\Services\PdfProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ConvertPdfToWebpJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Magazine $magazine
    ) {}

    /**
     * Execute the job.
     */
    public function handle(PdfProcessor $pdfProcessor): void
    {
        $pages = $pdfProcessor->convert($this->magazine);

        // If the magazine was already published directly, ensure public pages are copied
        if (! empty($pages) && $this->magazine->status->value === 'published') {
            $pdfProcessor->publishPages($this->magazine);
        }
    }
}
