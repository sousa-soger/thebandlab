<?php

namespace App\Notifications;

use App\Enums\EmailStatus;
use Illuminate\Mail\SentMessage;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Channels\MailChannel;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SubmissionMailChannel
{
    public function __construct(private MailChannel $mail) {}

    public function send(object $notifiable, SubmissionNotification $notification): ?SentMessage
    {
        // Laravel's failover transport returns a SentMessage even when only the log succeeded.
        // Send each recipient independently so one rejection cannot suppress the other email.
        $mailer = config('mail.default');
        $notification->mailer = $mailer === 'failover' ? 'smtp' : $mailer;
        $transport = config("mail.mailers.{$notification->mailer}.transport");

        try {
            $sent = $this->mail->send($notifiable, $notification);
        } catch (TransportExceptionInterface $exception) {
            // Let queued mail use the worker's existing retry policy before falling back.
            if ($notification->usesWorker()) {
                throw $exception;
            }

            $this->logFailure($notification, $exception);

            return null;
        }

        if ($sent === null) {
            $notification->delivery->record(EmailStatus::Failed, reason: 'No message accepted by the mailer.');

            return null;
        }

        $status = match ($transport) {
            'log' => EmailStatus::Logged,
            'array' => EmailStatus::Simulated,
            default => EmailStatus::Sent,
        };
        $notification->delivery->record($status, $status === EmailStatus::Sent ? $sent->getMessageId() : null);

        return $sent;
    }

    public function logFailure(SubmissionNotification $notification, TransportExceptionInterface $exception): void
    {
        $notification->mailer = 'log';
        $notifiable = (new AnonymousNotifiable)->route('mail', $notification->delivery->recipient);
        $logged = null;

        try {
            $logged = $this->mail->send($notifiable, $notification);
        } finally {
            $notification->delivery->record(
                EmailStatus::Failed,
                reason: $this->failureReason($exception),
                fallbackLogged: $logged !== null,
            );
        }
    }

    private function failureReason(TransportExceptionInterface $exception): string
    {
        // Never persist SMTP transcripts, which may include authentication data.
        $message = strtolower($exception->getMessage());

        return match (true) {
            str_contains($message, 'authenticat'), $exception->getCode() === 535 => 'SMTP authentication failed',
            str_contains($message, 'timed out') => 'Mail server timed out',
            str_contains($message, 'connect') => 'Could not connect to the mail server',
            $exception->getCode() >= 400 && $exception->getCode() < 600 => 'Mail server rejected the message ('.$exception->getCode().')',
            default => 'Mail transport failed',
        };
    }
}
