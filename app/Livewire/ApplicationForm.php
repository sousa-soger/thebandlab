<?php

namespace App\Livewire;

use App\Livewire\Concerns\GuardsPublicSubmissions;
use App\Models\Application;
use App\Models\Lab;
use App\Notifications\SubmissionReceived;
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

    public string $recordingUrl = '';

    public string $availability = '';

    public bool $consent = false;

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->guardSubmission('application');
        $paid = $this->applicationType === 'paid_performer';
        $validated = $this->validate([
            'applicationType' => ['required', 'in:band_member,paid_performer,music_instructor,event_volunteer'],
            'labId' => ['nullable', 'exists:labs,id'],
            'firstName' => ['required', 'string', 'max:80'],
            'lastName' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'dateOfBirth' => ['nullable', 'date', 'before:today'],
            'instrumentOrRole' => [$paid ? 'required' : 'nullable', 'string', 'max:160'],
            'experience' => [$paid ? 'required' : 'nullable', 'string', 'max:3000'],
            'recordingUrl' => [$paid ? 'required' : 'nullable', 'url', 'max:500'],
            'availability' => [$paid ? 'required' : 'nullable', 'string', 'max:300'],
            'consent' => ['accepted'],
            'website' => ['max:0'],
        ]);

        $payload = $paid ? [
            'recording_url' => $validated['recordingUrl'],
            'availability' => $validated['availability'],
        ] : null;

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
            'payload' => $payload,
            'consent_at' => now(),
        ]);

        (new SubmissionReceived(
            'New participation application',
            $application->first_name.' applied as '.str_replace('_', ' ', $application->application_type).'.',
            url('/admin/applications'),
        ))->sendTo($application, 'Application', 'Team', config('mail.contact_address'));

        (new SubmissionReceived(
            'We received your application',
            'Thank you for applying to The Band Lab. We’ve received your application and will be in touch about the next steps after we review it.',
        ))->sendTo($application, 'Application', 'Visitor', $application->email);

        $type = $this->applicationType;
        $this->reset();
        $this->applicationType = $type;
        $this->submitted = true;
        $this->dispatch('tbl-form-submitted', form: 'join');
    }

    public function render()
    {
        return view('livewire.application-form', [
            'labs' => Lab::query()->where('is_active', true)->orderBy('display_order')->get(),
        ]);
    }
}
