<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $heading,
        public readonly string $summary,
        public readonly ?string $actionUrl = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject($this->heading)
            ->greeting($this->heading)
            ->line($this->summary);

        if ($this->actionUrl) {
            $message->action('Review submission', $this->actionUrl);
        }

        return $message->line('This message was sent by The Band Lab website.');
    }
}
