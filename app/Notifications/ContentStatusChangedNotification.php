<?php

namespace App\Notifications;

use App\Enums\ContentStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContentStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Model $content,
        public ContentStatus $newStatus,
        public ?string $note = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusText = match ($this->newStatus) {
            ContentStatus::Published => 'Diterbitkan (Published)',
            ContentStatus::RevisionRequested => 'Perlu Revisi (Revision Requested)',
            ContentStatus::Rejected => 'Ditolak (Rejected)',
            ContentStatus::Pending => 'Menunggu Review (Pending)',
            ContentStatus::Draft => 'Kembali ke Draft',
            default => $this->newStatus->value,
        };

        $contentType = class_basename($this->content) === 'Magazine' ? 'Majalah' : 'Berita';

        $mail = (new MailMessage)
            ->subject("[Chitra Vidya] Status {$contentType} Diperbarui: {$this->content->title}")
            ->greeting("Halo, {$notifiable->name}!")
            ->line("Status {$contentType} Anda yang berjudul \"{$this->content->title}\" telah diperbarui menjadi **{$statusText}**.");

        if (! empty($this->note)) {
            $mail->line('**Catatan dari Redaksi:**')
                ->line("\"{$this->note}\"");
        }

        $url = class_basename($this->content) === 'Magazine'
            ? route('dashboard.magazines.index')
            : route('dashboard.articles.index');

        return $mail->action('Buka Dashboard', $url)
            ->line('Terima kasih atas kontribusi Anda untuk media sekolah Chitra Vidya.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'content_type' => class_basename($this->content),
            'content_id' => $this->content->getKey(),
            'title' => $this->content->title,
            'status' => $this->newStatus->value,
            'note' => $this->note,
        ];
    }
}
