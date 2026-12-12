<?php

namespace App\Models\Concerns;

use App\Models\SubmissionEmail;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasSubmissionEmails
{
    public function submissionEmails(): MorphMany
    {
        return $this->morphMany(SubmissionEmail::class, 'submission')->orderBy('audience');
    }

    protected static function bootHasSubmissionEmails(): void
    {
        static::deleted(function ($record): void {
            if (! method_exists($record, 'isForceDeleting') || $record->isForceDeleting()) {
                $record->submissionEmails()->delete();
            }
        });
    }
}
