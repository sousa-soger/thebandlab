<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\Donation;
use App\Notifications\SubmissionReceived;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Livewire\WithFileUploads;

class DonationForm extends Component
{
    use GuardsPublicSubmissions, WithFileUploads;

    public string $salutation = '';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $address = '';

    public string $postcode = '';

    public string $city = '';

    public string $state = '';

    public string $country = 'Malaysia';

    public string $amount = '';

    public string $transferMethod = 'bank_transfer';

    public bool $isAnonymous = false;

    public bool $receiptRequested = false;

    public string $remarks = '';

    public $proof = null;

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('donation');
        $validated = $this->validate([
            'salutation' => ['nullable', 'string', 'max:20'],
            'firstName' => ['required', 'string', 'max:80'],
            'lastName' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'organisation' => ['nullable', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:500'],
            'postcode' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'transferMethod' => ['required', 'in:bank_transfer,cash,other'],
            'isAnonymous' => ['boolean'],
            'receiptRequested' => ['boolean'],
            'remarks' => ['nullable', 'string', 'max:3000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $proofPath = $this->proof?->store('donation-proofs', 'local');
        $donation = Donation::create([
            'salutation' => $validated['salutation'],
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'organisation' => $validated['organisation'],
            'address' => $validated['address'],
            'postcode' => $validated['postcode'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'country' => $validated['country'],
            'amount' => $validated['amount'],
            'transfer_method' => $validated['transferMethod'],
            'is_anonymous' => $validated['isAnonymous'],
            'receipt_requested' => $validated['receiptRequested'],
            'remarks' => $validated['remarks'],
            'proof_path' => $proofPath,
            'consent_at' => now(),
        ]);

        Notification::route('mail', config('mail.admin_address'))->notify(
            new SubmissionReceived('New donation record', 'A manual donation of RM '.number_format((float) $donation->amount, 2).' was submitted for review.', url('/admin/donations')),
        );

        Notification::route('mail', $donation->email)->notify(
            new SubmissionReceived('We received your donation record', 'The Band Lab team will verify the details and contact you if more information is required.'),
        );

        $this->reset();
        $this->country = 'Malaysia';
        $this->transferMethod = 'bank_transfer';
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.donation-form');
    }
}
