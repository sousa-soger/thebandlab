<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\NewsletterSubscriber;
use App\Notifications\SubmissionReceived;
use Illuminate\Support\Str;
use Livewire\Component;

class NewsletterForm extends Component
{
    use GuardsPublicSubmissions;

    public bool $editorial = false;

    public string $name = '';

    public string $email = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('newsletter');
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $subscriber = NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'status' => 'subscribed',
                'unsubscribe_token' => hash('sha256', Str::uuid()->toString()),
                'consent_at' => now(),
                'unsubscribed_at' => null,
            ],
        );

        if ($subscriber->wasRecentlyCreated || $subscriber->wasChanged(['status', 'unsubscribed_at'])) {
            (new SubmissionReceived(
                'You’re on The Band Lab mailing list',
                'Thanks for signing up. We’ll send concert announcements and programme updates to this address.',
            ))->sendTo($subscriber, 'Newsletter', 'Visitor', $subscriber->email);
        }

        $this->reset(['name', 'email', 'consent', 'website']);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
