<?php

namespace App\Actions\Review;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Models\ReviewLog;
use App\Models\User;
use App\Notifications\ContentStatusChangedNotification;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransferPublisherAction
{
    /**
     * Transfer an article or magazine to another publisher.
     */
    public function execute(Article|Magazine $content, User $actor, Publisher $newPublisher, string $note): Article|Magazine
    {
        $trimmedNote = trim($note);
        if (empty($trimmedNote)) {
            throw new InvalidArgumentException('Catatan pemindahan penerbit wajib diisi.');
        }

        if (! $newPublisher->is_active) {
            throw new InvalidArgumentException('Penerbit tujuan tidak aktif.');
        }

        if ($content->publisher_id === $newPublisher->id) {
            throw new InvalidArgumentException('Penerbit tujuan tidak boleh sama dengan penerbit saat ini.');
        }

        return DB::transaction(function () use ($content, $actor, $newPublisher, $trimmedNote) {
            $fromStatus = $content->status;
            $oldPublisherName = $content->publisher?->name ?? 'Sebelumnya';

            $content->publisher_id = $newPublisher->id;
            $content->status = ContentStatus::Pending;
            $content->reviewed_by = null;
            $content->reviewed_at = null;
            $content->save();

            $logNote = "[Pindah Penerbit: {$oldPublisherName} -> {$newPublisher->name}] {$trimmedNote}";

            ReviewLog::create([
                'actor_id' => $actor->id,
                'reviewable_type' => $content instanceof Article ? 'article' : 'magazine',
                'reviewable_id' => $content->id,
                'from_status' => $fromStatus,
                'to_status' => ContentStatus::Pending,
                'note' => $logNote,
                'created_at' => now(),
            ]);

            $type = $content instanceof Article ? 'article' : 'magazine';
            AuditLogger::log("{$type}.transferred_publisher", $content, [
                'from_publisher_id' => $content->getOriginal('publisher_id'),
                'to_publisher_id' => $newPublisher->id,
                'to_publisher_name' => $newPublisher->name,
                'note' => $trimmedNote,
            ], $actor);

            if ($content->user) {
                $content->user->notify(new ContentStatusChangedNotification(
                    $content,
                    ContentStatus::Pending,
                    "Kiriman dipindahkan ke penerbit {$newPublisher->name}. Catatan: {$trimmedNote}"
                ));
            }

            return $content;
        });
    }
}
