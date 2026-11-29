<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GalaPlannerSent extends Notification
{
    use Queueable;

    public function __construct(public string $name) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Your Gala Music Planner from The Band Lab')
            ->greeting("Hello {$this->name},")
            ->line('Thank you for requesting The Gala Music Planner from The Band Lab.')
            ->line('We have attached the checklist PDF below. When you are ready to plan live music for your event, reply to this email or submit an enquiry at https://thebandlab.com/book-us#enquiry.');

        $pdfPath = public_path('assets/v2/gala-music-planner.pdf');
        if (is_file($pdfPath)) {
            $mail->attach($pdfPath, [
                'as' => 'The-Band-Lab-Gala-Music-Planner.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
