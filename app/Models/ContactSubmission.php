<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use App\Models\Concerns\HasSubmissionEmails;
use App\Models\Concerns\LogsChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactSubmission extends Model
{
    use HasFactory, HasSubmissionEmails, LogsChanges, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => SubmissionStatus::class,
            'consent_at' => 'datetime',
        ];
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }
}
