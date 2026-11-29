<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\ContactSubmission;
use App\Models\Lab;
use App\Notifications\SubmissionReceived;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ContactForm extends Component
{
    use GuardsPublicSubmissions;

    #[Locked]
    public string $variant = 'default';

    public string $replyTo = '';

    public int $bookingStep = 1;

    public string $eventDate = '';

    public string $eventType = '';

    public string $package = '';

    public string $ensemble = '';

    public string $country = '';

    public string $giftFrequency = 'once';

    public string $giftAmount = '100';

    public string $customAmount = '';

    public bool $needsInvoice = false;

    public string $organisationName = '';

    public string $billingAddress = '';

    public ?int $labId = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = '';

    public string $message = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public string $confirmationMessage = '';

    public function mount(): void
    {
        if ($this->variant === 'editorial' && request()->query('topic') === 'Sponsorship') {
            $this->subject = 'Sponsorship';
        }
    }

    public function nextBookingStep(): void
    {
        if ($this->variant === 'booking') {
            $this->validateBooking();
            $this->bookingStep = 2;
        }
    }

    public function submit(): void
    {
        $this->guardSubmission('contact');
        $acceptsPhone = in_array($this->variant, ['editorial', 'festival', 'booking'], true);
        if ($acceptsPhone) {
            $this->validate(['replyTo' => ['required', 'string', 'max:190', $this->validateReplyTo(...)]]);
            $reply = trim($this->replyTo);
            $this->email = str_contains($reply, '@') ? $reply : '';
            $this->phone = $this->email === '' ? $reply : '';
        }
        if ($this->variant === 'booking') {
            $this->validateBooking();
            $this->subject = 'Performance enquiry';
        }
        if ($this->variant === 'festival') {
            $this->validate([
                'ensemble' => ['required', 'in:Band,Orchestra,Choir,Other'],
                'country' => ['required', 'string', 'max:100'],
            ]);
            $this->subject = 'SIBOCFest 2028 interest';
            $this->message = "Ensemble: {$this->ensemble}\nCountry: {$this->country}";
        }
        if ($this->variant === 'gift') {
            $rules = [
                'giftFrequency' => ['required', 'in:once,monthly'],
                'giftAmount' => ['required', 'in:50,100,250,500'],
                'customAmount' => ['nullable', 'numeric', 'min:1', 'max:1000000'],
            ];
            if ($this->needsInvoice) {
                $rules['organisationName'] = ['required', 'string', 'max:190'];
                $rules['billingAddress'] = ['required', 'string', 'max:500'];
            }
            $this->validate($rules);
            $amount = $this->customAmount === '' ? $this->giftAmount : $this->customAmount;
            $this->subject = $this->needsInvoice ? 'Gift invoice request' : 'Gift details';
            $this->message = 'Interested in giving RM'.number_format((float) $amount, 2).' '.($this->giftFrequency === 'monthly' ? 'per month' : 'as a one-off gift').'.';
            if ($this->needsInvoice) {
                $this->message .= "\nInvoice requested: Yes\nOrganisation: {$this->organisationName}\nBilling address: {$this->billingAddress}";
            }
        }
        $validated = $this->validate([
            'labId' => ['nullable', 'exists:labs,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => [$acceptsPhone ? 'nullable' : 'required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $submission = ContactSubmission::create([
            'lab_id' => $validated['labId'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?: null,
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'message' => $this->variant === 'booking'
                ? trim(($this->package !== '' ? "Package: {$this->package}\n" : '')."Event date: {$this->eventDate}\nEvent type: {$this->eventType}\n\n".$validated['message'])
                : $validated['message'],
            'consent_at' => now(),
        ]);

        Notification::route('mail', config('mail.contact_address'))->notify(
            new SubmissionReceived('New website enquiry', $submission->subject, url('/admin/contact-submissions')),
        );

        if ($submission->email) {
            Notification::route('mail', $submission->email)->notify(
                new SubmissionReceived('We received your enquiry', 'The Band Lab team will review your message and respond using the contact details you provided.'),
            );
        }

        $confirmation = match ($this->variant) {
            'gift' => $this->needsInvoice
                ? "Thank you. We'll email your invoice within two working days; payment details are on it."
                : 'Thank you. Please complete your gift with the DuitNow QR or bank details on this page.',
            'booking' => "Thank you. We've received your booking enquiry and will send a line-up, repertoire and quote proposal within 48 hours.",
            'festival' => "Thank you. We've registered your interest in SIBOCFest 2028 and will contact you first when places open.",
            default => "Thank you. We've received your message and will reply within two working days.",
        };

        $this->resetExcept('variant');
        $this->confirmationMessage = $confirmation;
        $this->submitted = true;
        $this->dispatch('tbl-form-submitted', form: match ($this->variant) {
            'editorial' => 'contact',
            'festival' => 'sibocfest_interest',
            default => $this->variant,
        });
    }

    private function validateBooking(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'replyTo' => ['required', 'string', 'max:190', $this->validateReplyTo(...)],
            'eventDate' => ['required', 'date', 'after_or_equal:today'],
            'eventType' => ['required', 'in:Gala or corporate dinner,State function,Launch,Wedding,Other'],
        ]);
    }

    private function validateReplyTo(string $attribute, mixed $value, \Closure $fail): void
    {
        $value = trim((string) $value);
        if (!filter_var($value, FILTER_VALIDATE_EMAIL) && !preg_match('/^\+?\d[\d\s().-]{6,24}$/D', $value)) {
            $fail('Enter a valid email or WhatsApp number.');
        }
    }

    public function render()
    {
        if (in_array($this->variant, ['editorial', 'gift', 'booking', 'festival'], true)) {
            return view('livewire.editorial-enquiry');
        }
        return view('livewire.contact-form', ['labs' => Lab::query()->where('is_active', true)->orderBy('display_order')->get()]);
    }
}
