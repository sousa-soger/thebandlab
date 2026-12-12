<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class SubmissionReceived extends SubmissionNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $heading,
        public readonly string $summary,
        public readonly ?string $actionUrl = null,
    ) {}

    protected function message(): MailMessage
    {
        if ($this->actionUrl === null) {
            return $this->acknowledgement($this->heading, $this->summary);
        }

        return (new MailMessage)
            ->subject($this->heading)
            ->greeting($this->heading)
            ->line($this->summary)
            ->action('Review submission', $this->actionUrl)
            ->line('This message was sent by The Band Lab website.');
    }
}
