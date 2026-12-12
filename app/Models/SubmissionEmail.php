<?php

namespace App\Models;

use App\Enums\EmailStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class SubmissionEmail extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['status' => EmailStatus::class, 'fallback_logged' => 'boolean'];
    }

    public function record(EmailStatus $status, ?string $messageId = null, ?string $reason = null, bool $fallbackLogged = false): void
    {
        $this->update([
            'status' => $status,
            'message_id' => $messageId,
            'reason' => $reason,
            'fallback_logged' => $fallbackLogged,
        ]);

        $this->logStatus();
    }

    public function logStatus(): void
    {
        $mailer = config('mail.default');
        $message = match ($this->status) {
            EmailStatus::Sent => in_array($mailer, ['smtp', 'failover'], true)
                ? 'Submission email accepted by SMTP'
                : 'Submission email accepted by mail transport',
            EmailStatus::Failed => $this->fallback_logged ? 'Submission email failed, fallback logged' : 'Submission email failed',
            EmailStatus::Logged => 'Submission email logged only',
            EmailStatus::Simulated => 'Submission email simulated',
            EmailStatus::Queued => 'Submission email queued',
        };

        Log::channel('mail')->log($this->status === EmailStatus::Failed ? 'error' : 'info', $message, [
            'form' => $this->form,
            'submission_id' => $this->submission_id,
            'audience' => $this->audience,
            'recipient' => $this->recipient,
            'status' => $this->status->value,
            'mailer' => $mailer,
            'message_id' => $this->message_id,
            'reason' => $this->reason,
            'fallback_logged' => (bool) $this->fallback_logged,
        ]);
    }
}
