<?php

namespace Tests\Feature;

use App\Livewire\ApplicationForm;
use App\Livewire\ContactForm;
use App\Livewire\GalaPlannerForm;
use App\Livewire\InKindDonationForm;
use App\Livewire\NewsletterForm;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\Lab;
use App\Notifications\ContactEnquiry;
use App\Notifications\GalaPlannerSent;
use App\Notifications\SubmissionReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class SubmissionFlowsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    public function test_contact_submission_is_persisted(): void
    {
        Livewire::test(ContactForm::class)
            ->set('labId', Lab::query()->where('slug', 'tbl')->value('id'))
            ->set('name', 'Amina Rahman')
            ->set('email', 'amina@example.test')
            ->set('subject', 'Programme enquiry')
            ->set('message', 'I would like to learn more about the next community programme.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('contact_submissions', ['email' => 'amina@example.test']);
    }

    public function test_editorial_contact_accepts_a_whatsapp_only_reply_number(): void
    {
        Livewire::test(ContactForm::class, ['variant' => 'editorial'])
            ->set('name', 'Amina Rahman')
            ->set('replyTo', '+60 12-345 6789')
            ->set('subject', 'Joining a programme')
            ->set('message', 'I would like to learn more about the Strings Lab.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('contact_submissions', ['email' => null, 'phone' => '+60 12-345 6789']);
    }

    public function test_booking_and_festival_enquiries_use_the_contact_inbox(): void
    {
        Livewire::test(ContactForm::class, ['variant' => 'booking'])
            ->call('nextBookingStep')->assertHasErrors(['name', 'replyTo', 'eventDate', 'eventType'])
            ->set('name', 'Amina Rahman')
            ->set('replyTo', 'amina@example.test')
            ->set('eventDate', now()->addMonth()->toDateString())
            ->set('eventType', 'Wedding')
            ->call('nextBookingStep')->assertSet('bookingStep', 2)
            ->set('message', 'We would like a quartet for our wedding reception.')
            ->set('consent', true)
            ->call('submit')->assertHasNoErrors()->assertSet('submitted', true);

        Livewire::test(ContactForm::class, ['variant' => 'festival'])
            ->set('name', 'Example Wind Band')
            ->set('replyTo', 'band@example.test')
            ->set('country', 'Malaysia')
            ->set('ensemble', 'Band')
            ->set('consent', true)
            ->call('submit')->assertHasNoErrors()->assertSet('submitted', true);

        $this->assertDatabaseHas('contact_submissions', ['email' => 'amina@example.test', 'subject' => 'Performance enquiry']);
        $this->assertDatabaseHas('contact_submissions', ['email' => 'band@example.test', 'subject' => 'SIBOCFest 2028 interest']);
        $this->assertReceipt('amina@example.test', 'We received your booking enquiry', 'Your booking is still pending confirmation.');
        $this->assertReceipt('band@example.test', 'Your interest in SIBOCFest 2028 is registered', 'when places open');
    }

    public function test_application_is_persisted(): void
    {
        Livewire::test(ApplicationForm::class)
            ->set('applicationType', 'band_member')
            ->set('firstName', 'Jules')
            ->set('lastName', 'Tan')
            ->set('email', 'jules@example.test')
            ->set('phone', '0123456789')
            ->set('instrumentOrRole', 'Clarinet')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('applications', ['email' => 'jules@example.test']);
        Notification::assertSentOnDemand(
            SubmissionReceived::class,
            fn ($notification, $channels, $notifiable) => ($notifiable->routes['mail'] ?? null) === config('mail.contact_address'),
        );
    }

    public function test_gift_form_supports_anonymous_and_invoice_requests(): void
    {
        Livewire::test(ContactForm::class, ['variant' => 'gift'])
            ->set('name', 'Alex Wong')
            ->set('email', 'alex@example.test')
            ->set('giftAmount', '250')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSee('Thank you. Please complete your gift with the DuitNow QR or bank details on this page.');

        Livewire::test(ContactForm::class, ['variant' => 'gift'])
            ->set('name', 'Mei Ling')
            ->set('email', 'mei@company.test')
            ->set('needsInvoice', true)
            ->set('consent', true)
            ->call('submit')
            ->assertHasErrors(['organisationName', 'billingAddress'])
            ->set('organisationName', 'Acme Sarawak Sdn Bhd')
            ->set('billingAddress', '12 Jalan Padungan, 93100 Kuching')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSee("Thank you. We'll email your invoice within two working days; payment details are on it.");

        $this->assertDatabaseHas('contact_submissions', ['email' => 'mei@company.test', 'subject' => 'Gift invoice request']);
        $this->assertReceipt('alex@example.test', 'We received your gift details', 'This email confirms your submission only.');
        $this->assertReceipt('mei@company.test', 'We received your invoice request', 'within two working days');
    }

    private function assertReceipt(string $recipient, string $subject, string $body): void
    {
        Notification::assertSentOnDemand(
            ContactEnquiry::class,
            function ($notification, $channels, $notifiable) use ($recipient, $subject, $body) {
                if ($notifiable->routes['mail'] !== $recipient) {
                    return false;
                }

                $mail = $notification->toMail($notifiable);

                return $mail->subject === $subject && str_contains(implode(' ', $mail->introLines), $body);
            },
        );
    }

    public function test_sponsorship_topic_is_preselected_from_query_string(): void
    {
        Livewire::withQueryParams(['topic' => 'Sponsorship'])
            ->test(ContactForm::class, ['variant' => 'editorial'])
            ->assertSet('subject', 'Sponsorship');
    }

    public function test_in_kind_offer_and_newsletter_subscription_are_persisted(): void
    {
        Livewire::test(InKindDonationForm::class)
            ->set('firstName', 'Noah')
            ->set('lastName', 'Lim')
            ->set('email', 'noah@example.test')
            ->set('phone', '0130000000')
            ->set('donationType', 'instrument')
            ->set('description', 'A well maintained student clarinet with its original case.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        Livewire::test(NewsletterForm::class)
            ->set('name', 'Noah Lim')
            ->set('email', 'noah@example.test')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('in_kind_donations', ['email' => 'noah@example.test']);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'noah@example.test']);
    }

    public function test_gala_planner_form_emails_pdf_notifies_contact_and_subscribes(): void
    {
        Livewire::test(GalaPlannerForm::class)
            ->set('name', 'Wei Ming')
            ->set('email', 'weiming@company.test')
            ->set('eventDate', now()->addMonths(2)->toDateString())
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSee('gala-music-planner.pdf');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'weiming@company.test']);
        $this->assertDatabaseHas('contact_submissions', ['email' => 'weiming@company.test', 'subject' => 'Gala Music Planner request']);

        Notification::assertCount(2);
        Notification::assertSentOnDemand(
            GalaPlannerSent::class,
            fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'weiming@company.test'
                && $notification->toMail($notifiable)->attachments[0]['file'] === public_path('assets/v2/gala-music-planner.pdf'),
        );
        Notification::assertSentOnDemand(
            SubmissionReceived::class,
            fn ($notification, $channels, $notifiable) => ($notifiable->routes['mail'] ?? null) === config('mail.contact_address'),
        );
    }

    public function test_booking_form_records_selected_package_and_paid_performer_application_validates_fields(): void
    {
        Livewire::test(ContactForm::class, ['variant' => 'booking'])
            ->set('name', 'Priya Nair')
            ->set('replyTo', 'priya@corp.test')
            ->set('eventDate', now()->addMonth()->toDateString())
            ->set('eventType', 'Gala or corporate dinner')
            ->set('package', 'The Orchestra')
            ->call('nextBookingStep')
            ->assertSet('bookingStep', 2)
            ->set('message', 'Annual gala dinner for 600 guests.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        $booking = ContactSubmission::query()->where('email', 'priya@corp.test')->firstOrFail();
        $this->assertStringContainsString('Package: The Orchestra', $booking->message);

        Livewire::test(ApplicationForm::class)
            ->set('applicationType', 'paid_performer')
            ->set('firstName', 'Daniel')
            ->set('lastName', 'Liew')
            ->set('email', 'daniel@example.test')
            ->set('phone', '0123456789')
            ->set('consent', true)
            ->call('submit')
            ->assertHasErrors(['instrumentOrRole', 'experience', 'recordingUrl', 'availability'])
            ->set('instrumentOrRole', 'Trumpet')
            ->set('experience', '10 years symphonic and big band performance.')
            ->set('recordingUrl', 'https://youtube.com/watch?v=dQw4w9WgXcQ')
            ->set('availability', 'Weekends and evenings')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $app = Application::query()->where('email', 'daniel@example.test')->firstOrFail();
        $this->assertSame('paid_performer', $app->application_type);
        $this->assertSame('https://youtube.com/watch?v=dQw4w9WgXcQ', $app->payload['recording_url']);
        $this->assertSame('Weekends and evenings', $app->payload['availability']);
    }
}
