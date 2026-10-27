<?php

namespace App\Console\Commands;

use App\Models\Magazine;
use App\Services\PdfProcessor;
use Illuminate\Console\Command;

class ReprocessMagazineCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'magazine:reprocess {id? : ID majalah opsional}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Konversi ulang berkas PDF majalah menjadi lembar WebP untuk flipbook';

    /**
     * Execute the console command.
     */
    public function handle(PdfProcessor $pdfProcessor): int
    {
        if (! $pdfProcessor->isPopplerInstalled()) {
            $this->error('Utilitas Poppler (pdftoppm) belum terpasang di sistem server!');
            $this->warn('Silakan jalankan perintah berikut di terminal Linux Anda:');
            $this->line('  sudo apt update && sudo apt install -y poppler-utils');

            return Command::FAILURE;
        }

        $id = $this->argument('id');
        $query = Magazine::query()->whereNotNull('pdf_path');

        if ($id) {
            $query->where('id', $id);
        }

        $magazines = $query->get();

        if ($magazines->isEmpty()) {
            $this->warn('Tidak ada majalah dengan berkas PDF yang ditemukan.');

            return Command::SUCCESS;
        }

        foreach ($magazines as $magazine) {
            $this->info("Memproses majalah #{$magazine->id}: {$magazine->title}...");
            $pages = $pdfProcessor->convert($magazine);

            if ($magazine->status->value === 'published') {
                $pdfProcessor->publishPages($magazine);
            }

            $count = count($pages);
            $this->info("Berhasil mengonversi {$count} lembar halaman untuk majalah #{$magazine->id}.");
        }

        $this->info('Selesai memproses semua majalah.');

        return Command::SUCCESS;
    }
}
