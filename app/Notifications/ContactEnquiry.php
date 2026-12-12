<?php

namespace App\Notifications;

use App\Models\ContactSubmission;
use Illuminate\Notifications\Messages\MailMessage;

class ContactEnquiry extends SubmissionNotification
{
    private function __construct(
        private readonly ?ContactSubmission $submission,
        private readonly string $variant = 'default',
        private readonly bool $needsInvoice = false,
    ) {}

    public static function forTeam(ContactSubmission $submission): self
    {
        return new self($submission);
    }

    public static function forVisitor(string $variant, bool $needsInvoice): self
    {
        return new self(null, $variant, $needsInvoice);
    }

    protected function message(): MailMessage
    {
        $submission = $this->submission;

        if ($submission === null) {
            return match ($this->variant) {
                'booking' => $this->acknowledgement(
                    'We received your booking enquiry',
                    'Thank you for considering The Band Lab for your event. We’ll send you a proposed line-up, repertoire and quote within 48 hours. Your booking is still pending confirmation.',
                ),
                'festival' => $this->acknowledgement(
                    'Your interest in SIBOCFest 2028 is registered',
                    'Thank you for your interest in SIBOCFest 2028. We’ve added your group to our interest list and will contact you when places open.',
                ),
                'gift' => $this->needsInvoice
                    ? $this->acknowledgement(
                        'We received your invoice request',
                        'Thank you for supporting The Band Lab. We’ve received your request and will email your invoice with payment details within two working days.',
                    )
                    : $this->acknowledgement(
                        'We received your gift details',
                        'Thank you for supporting The Band Lab. We’ve received your gift details. This email confirms your submission only. Please keep your bank’s transfer confirmation as proof of payment.',
                    ),
                default => $this->acknowledgement(
                    'We received your enquiry',
                    'Thank you for getting in touch with The Band Lab. We’ve received your message and will get back to you soon.',
                ),
            };
        }

        $mail = new MailMessage;
        if ($submission->email) {
            $mail->replyTo($submission->email);
        }

        // Keep user-supplied text literal, including line breaks and Markdown.
        return $mail->subject('New website enquiry #'.$submission->id)
            ->view(['raw' => implode("\n", [
                "Name: {$submission->name}",
                'Email: '.($submission->email ?: 'Not provided'),
                'Phone: '.($submission->phone ?: 'Not provided'),
                "Subject: {$submission->subject}",
                '',
                $submission->message,
                '',
                'Review submission: '.url('/admin/contact-submissions'),
            ])]);
    }
}
