<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\InKindDonation;
use App\Notifications\SubmissionReceived;
use Livewire\Component;

class InKindDonationForm extends Component
{
    use GuardsPublicSubmissions;

    public string $salutation = '';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $donationType = 'instrument';

    public string $description = '';

    public string $remarks = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('in-kind-donation');
        $validated = $this->validate([
            'salutation' => ['nullable', 'string', 'max:20'],
            'firstName' => ['required', 'string', 'max:80'],
            'lastName' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'organisation' => ['nullable', 'string', 'max:160'],
            'donationType' => ['required', 'in:instrument,equipment,service,venue,other'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'remarks' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $donation = InKindDonation::create([
            'salutation' => $validated['salutation'],
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'organisation' => $validated['organisation'],
            'donation_type' => $validated['donationType'],
            'description' => $validated['description'],
            'remarks' => $validated['remarks'],
            'consent_at' => now(),
        ]);

        (new SubmissionReceived(
            'New in-kind donation offer',
            $donation->first_name.' offered '.str_replace('_', ' ', $donation->donation_type).'.',
            url('/admin/in-kind-donations'),
        ))->sendTo($donation, 'In-kind donation', 'Team', config('mail.admin_address'));

        (new SubmissionReceived(
            'We received your donation offer',
            'Thank you for supporting The Band Lab. We’ve received your donation offer. Our team will review it and contact you to discuss the next steps.',
        ))->sendTo($donation, 'In-kind donation', 'Visitor', $donation->email);

        $this->reset();
        $this->donationType = 'instrument';
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.in-kind-donation-form');
    }
}
