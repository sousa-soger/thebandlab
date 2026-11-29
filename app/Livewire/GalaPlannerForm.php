<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\ContactSubmission;
use App\Models\NewsletterSubscriber;
use App\Notifications\GalaPlannerSent;
use App\Notifications\SubmissionReceived;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Livewire\Component;

class GalaPlannerForm extends Component
{
    use GuardsPublicSubmissions;

    public string $name = '';

    public string $email = '';

    public string $eventDate = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('planner');
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'eventDate' => ['nullable', 'date', 'after_or_equal:today'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => 'Gala Music Planner request',
            'message' => 'Event date: '.($validated['eventDate'] ?: 'Not specified'),
            'consent_at' => now(),
        ]);

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'status' => 'subscribed',
                'unsubscribe_token' => hash('sha256', Str::uuid()->toString()),
                'consent_at' => now(),
                'unsubscribed_at' => null,
            ],
        );

        Notification::route('mail', $validated['email'])->notify(
            new GalaPlannerSent($validated['name']),
        );

        Notification::route('mail', config('mail.contact_address'))->notify(
            new SubmissionReceived(
                'Gala Music Planner requested',
                "{$validated['name']} ({$validated['email']}) requested the Gala Music Planner.",
                url('/admin/contact-submissions'),
            ),
        );

        $this->reset(['name', 'email', 'eventDate', 'consent', 'website']);
        $this->submitted = true;
        $this->dispatch('tbl-form-submitted', form: 'gala_planner');
    }

    public function render()
    {
        return view('livewire.gala-planner-form');
    }
}
