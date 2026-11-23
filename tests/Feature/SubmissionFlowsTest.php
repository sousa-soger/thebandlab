<?php

namespace Tests\Feature;

use App\Livewire\ApplicationForm;
use App\Livewire\ContactForm;
use App\Livewire\DonationForm;
use App\Livewire\InKindDonationForm;
use App\Livewire\NewsletterForm;
use App\Models\Lab;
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
    }

    public function test_financial_donation_record_is_persisted(): void
    {
        Livewire::test(DonationForm::class)
            ->set('firstName', 'Maya')
            ->set('lastName', 'Lee')
            ->set('email', 'maya@example.test')
            ->set('phone', '0120000000')
            ->set('address', '10 Music Road')
            ->set('postcode', '93000')
            ->set('city', 'Kuching')
            ->set('state', 'Sarawak')
            ->set('country', 'Malaysia')
            ->set('amount', '50.00')
            ->set('transferMethod', 'bank_transfer')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('donations', ['email' => 'maya@example.test', 'amount' => 50]);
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
}
