<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait GuardsPublicSubmissions
{
    protected function guardSubmission(string $form): void
    {
        $key = 'public-form:'.$form.':'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'form' => 'Too many attempts. Please wait a minute and try again.',
            ]);
        }

        RateLimiter::hit($key, 60);
    }
}
