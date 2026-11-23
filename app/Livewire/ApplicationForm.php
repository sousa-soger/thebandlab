<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\Application;
use App\Models\Lab;
use App\Notifications\SubmissionReceived;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class ApplicationForm extends Component
{
    use GuardsPublicSubmissions;

    public string $applicationType = 'band_member';

    public ?int $labId = null;

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $phone = '';

    public string $dateOfBirth = '';

    public string $instrumentOrRole = '';

    public string $experience = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('application');
        $validated = $this->validate([
            'applicationType' => ['required', 'in:band_member,music_instructor,event_volunteer'],
            'labId' => ['nullable', 'exists:labs,id'],
            'firstName' => ['required', 'string', 'max:80'],
            'lastName' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'dateOfBirth' => ['nullable', 'date', 'before:today'],
            'instrumentOrRole' => ['nullable', 'string', 'max:160'],
            'experience' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $application = Application::create([
            'application_type' => $validated['applicationType'],
            'lab_id' => $validated['labId'],
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['dateOfBirth'] ?: null,
            'instrument_or_role' => $validated['instrumentOrRole'],
            'experience' => $validated['experience'],
            'consent_at' => now(),
        ]);

        Notification::route('mail', config('mail.admin_address'))->notify(
            new SubmissionReceived('New participation application', $application->first_name.' applied as '.str_replace('_', ' ', $application->application_type).'.', url('/admin/applications')),
        );

        Notification::route('mail', $application->email)->notify(
            new SubmissionReceived('We received your application', 'The Band Lab team will review your application and contact you with the next steps.'),
        );

        $type = $this->applicationType;
        $this->reset();
        $this->applicationType = $type;
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.application-form', [
            'labs' => Lab::query()->where('is_active', true)->orderBy('display_order')->get(),
        ]);
    }
}
