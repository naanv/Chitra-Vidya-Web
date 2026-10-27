<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PendingSubmissionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Model $content,
        public User $author
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $contentType = class_basename($this->content) === 'Magazine' ? 'Majalah' : 'Berita';

        return (new MailMessage)
            ->subject("[Chitra Vidya] Kiriman {$contentType} Baru Menunggu Review: {$this->content->title}")
            ->greeting('Halo, Redaksi Chitra Vidya!')
            ->line("Kontributor {$this->author->name} telah mengirimkan {$contentType} baru yang membutuhkan peninjauan.")
            ->line("**Judul:** {$this->content->title}")
            ->action('Periksa Antrean Review', route('dashboard.review.index'))
            ->line('Silakan tinjau dan berikan persetujuan atau catatan revisi.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'content_type' => class_basename($this->content),
            'content_id' => $this->content->getKey(),
            'title' => $this->content->title,
            'author_id' => $this->author->id,
            'author_name' => $this->author->name,
        ];
    }
}
