<?php

namespace App\Notifications;

use App\Enums\EmailStatus;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\InKindDonation;
use App\Models\NewsletterSubscriber;
use App\Models\SubmissionEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Notifications;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

abstract class SubmissionNotification extends Notification
{
    public ?SubmissionEmail $delivery = null;

    public ?string $mailer = null;

    public function sendTo(
        ContactSubmission|Application|InKindDonation|NewsletterSubscriber $submission,
        string $form,
        string $audience,
        string $recipient,
    ): void {
        $this->delivery = $submission->submissionEmails()->create([
            'form' => $form,
            'audience' => $audience,
            'recipient' => $recipient,
            'status' => EmailStatus::Queued,
        ]);

        if ($this->usesWorker()) {
            $this->delivery->logStatus();
        }

        try {
            Notifications::route('mail', $recipient)->notify($this);
        } catch (Throwable $exception) {
            $this->failed($exception);
            throw $exception;
        }
    }

    public function via(object $notifiable): array
    {
        return $this->delivery ? [SubmissionMailChannel::class] : ['mail'];
    }

    public function usesWorker(): bool
    {
        return $this instanceof ShouldQueue && config('queue.default') !== 'sync';
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->message()->mailer($this->mailer);
    }

    abstract protected function message(): MailMessage;

    protected function acknowledgement(string $subject, string $body): MailMessage
    {
        return (new MailMessage)
            ->subject($subject)
            ->replyTo(config('mail.contact_address'))
            ->greeting('Hello,')
            ->line($body)
            ->line('If you have any questions, just reply to this email.')
            ->salutation("Warm regards,  \nThe Band Lab team");
    }

    // Laravel also calls this after a queued notification exhausts its retries.
    public function failed(Throwable $exception): void
    {
        if ($this->delivery?->fresh()?->status !== EmailStatus::Queued) {
            return;
        }

        if ($exception instanceof TransportExceptionInterface) {
            app(SubmissionMailChannel::class)->logFailure($this, $exception);

            return;
        }

        $this->delivery->record(EmailStatus::Failed, reason: 'Notification failed: '.class_basename($exception));
    }
}
