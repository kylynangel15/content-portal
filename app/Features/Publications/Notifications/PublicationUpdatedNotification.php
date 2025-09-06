<?php

namespace App\Features\Publications\Notifications;

use App\Features\Publications\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PublicationUpdatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Publication $publication
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [
            'broadcast',
            'database'
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'An update has been made to a publication!',
            'data' => [
                'id' => $this->publication->id,
                'publication_no' => $this->publication->publication_no,
                'title' => $this->publication->title,
                'description' => $this->publication->description,
                'doc_type' => $this->publication->docType->title ?? null,
                'current_version_id' => $this->publication->currentVersion->id ?? null,
                'revision' => $this->publication->currentVersion->version_meta['revision'] ?? null,
                'applicable_config_no' => $this->publication->currentVersion->version_meta['applicable_config_no'] ?? null,
            ],
        ];
    }
}
