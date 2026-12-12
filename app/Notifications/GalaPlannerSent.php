<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;

class GalaPlannerSent extends SubmissionNotification
{
    use Queueable;

    protected function message(): MailMessage
    {
        $pdfPath = public_path('assets/v2/gala-music-planner.pdf');
        $hasPlanner = is_file($pdfPath);
        $mail = $this->acknowledgement(
            'Your Gala Music Planner from The Band Lab',
            $hasPlanner
                ? 'Thank you for requesting our Gala Music Planner. We’ve attached the PDF to help you plan live music for your event.'
                : 'We’ve received your request for the Gala Music Planner. Please reply to this email so we can send you a copy.',
        );
        if ($hasPlanner) {
            $mail->action('Enquire about live music', url('/book-us').'#enquiry');
            $mail->attach($pdfPath, [
                'as' => 'The-Band-Lab-Gala-Music-Planner.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
