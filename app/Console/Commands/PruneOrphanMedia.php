<?php

namespace App\Console\Commands;

use App\Models\MediaFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneOrphanMedia extends Command
{
    protected $signature = 'media:prune-orphans';

    protected $description = 'Hapus berkas media yang tidak terikat ke berita setelah 24 jam';

    public function handle(): int
    {
        $cutoff = now()->subHours(24);

        $orphans = MediaFile::whereNull('article_id')
            ->where('created_at', '<', $cutoff)
            ->get();

        $count = $orphans->count();

        foreach ($orphans as $media) {
            if ($media->path && Storage::disk('public')->exists($media->path)) {
                Storage::disk('public')->delete($media->path);
            }
            $media->delete();
        }

        $this->info("Berhasil membersihkan {$count} berkas media yatim (>24 jam).");

        return self::SUCCESS;
    }
}
