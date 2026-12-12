<?php

namespace Tests\Feature;

use App\Enums\EmailStatus;
use App\Filament\Resources\ContactSubmissions\Pages\ManageContactSubmissions;
use App\Livewire\ApplicationForm;
use App\Livewire\ContactForm;
use App\Livewire\InKindDonationForm;
use App\Livewire\NewsletterForm;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\InKindDonation;
use App\Models\NewsletterSubscriber;
use App\Models\SubmissionEmail;
use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Monolog\Handler\TestHandler;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Tests\TestCase;

class ContactMailTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private TestHandler $log;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'mail.default' => 'smtp',
            'mail.contact_address' => 'team@example.test',
            'mail.mailers.smtp' => ['transport' => 'smtp'],
            'mail.mailers.log.channel' => 'mail',
            'queue.default' => 'database',
        ]);
        $this->log = new TestHandler;
        Log::channel('mail')->getLogger()->setHandlers([$this->log]);
    }

    public function test_email_enquiry_delivers_two_separate_messages_and_resets_the_form(): void
    {
        $outbox = new ArrayTransport;
        Mail::extend('smtp', fn () => $outbox);

        $this->submitEnquiry('amina@example.test');

        $this->assertCount(2, $outbox->messages());
        $submission = ContactSubmission::sole();
        $deliveries = $submission->submissionEmails;
        $this->assertSame(['Team', 'Visitor'], $deliveries->pluck('audience')->all());
        $this->assertSame([EmailStatus::Sent, EmailStatus::Sent], $deliveries->pluck('status')->all());
        $this->assertSame($outbox->messages()[0]->getMessageId(), $deliveries[0]->message_id);
        $entry = $this->log->getRecords()[0];
        $this->assertSame('INFO', $entry->level->getName());
        $this->assertSame('Contact', $entry->context['form']);
        $this->assertSame($submission->id, $entry->context['submission_id']);
        $this->assertSame('team@example.test', $entry->context['recipient']);
        $this->assertSame('sent', $entry->context['status']);
        $this->assertFalse($this->log->hasDebugThatContains('Please send the schedule.'));
        $team = $outbox->messages()[0]->getOriginalMessage();
        $this->assertSame('team@example.test', $team->getTo()[0]->getAddress());
        $this->assertSame('amina@example.test', $team->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('Amina Rahman', $team->getTextBody());
        $this->assertStringContainsString('Joining a programme', $team->getTextBody());
        $this->assertStringContainsString('Please send the schedule.', $team->getTextBody());

        $receipt = $outbox->messages()[1]->getOriginalMessage();
        $this->assertSame('amina@example.test', $receipt->getTo()[0]->getAddress());
        $this->assertSame('team@example.test', $receipt->getReplyTo()[0]->getAddress());
        $this->assertSame('We received your enquiry', $receipt->getSubject());
        $this->assertStringContainsString('We’ve received your message and will get back to you soon.', $receipt->getTextBody());
        $this->assertStringContainsString('If you have any questions, just reply to this email.', $receipt->getTextBody());
        $this->assertStringContainsString('The Band Lab team', $receipt->getTextBody());
        $this->assertStringNotContainsString('/admin/', $receipt->getHtmlBody());
        $this->assertStringNotContainsString('Please send the schedule.', $receipt->getHtmlBody());
    }

    public function test_whatsapp_only_enquiry_sends_only_the_team_email(): void
    {
        $outbox = new ArrayTransport;
        Mail::extend('smtp', fn () => $outbox);

        $this->submitEnquiry('+60 12-345 6789');

        $team = $outbox->messages()->sole()->getOriginalMessage();
        $this->assertSame('Team', SubmissionEmail::sole()->audience);
        $this->assertSame('team@example.test', $team->getTo()[0]->getAddress());
        $this->assertSame([], $team->getReplyTo());
        $this->assertStringContainsString('+60 12-345 6789', $team->getTextBody());
    }

    public function test_smtp_failure_logs_both_emails_and_preserves_the_enquiry(): void
    {
        $failed = $this->createMock(TransportInterface::class);
        $failed->expects($this->exactly(2))->method('send')->willThrowException(new TransportException('Authentication failed: sensitive-example'));
        Mail::extend('smtp', fn () => $failed);

        $this->submitEnquiry('amina@example.test');

        $this->assertDatabaseHas('contact_submissions', ['email' => 'amina@example.test']);
        $this->assertTrue($this->log->hasDebugThatContains('To: team@example.test'));
        $this->assertTrue($this->log->hasDebugThatContains('Please send the schedule.'));
        $this->assertTrue($this->log->hasDebugThatContains('To: amina@example.test'));
        $this->assertTrue($this->log->hasErrorThatContains('fallback logged'));
        $this->assertFalse($this->log->hasInfoThatContains('accepted'));
        $this->assertSame(2, SubmissionEmail::where('status', 'failed')->where('fallback_logged', true)
            ->where('reason', 'SMTP authentication failed')->count());
    }

    public function test_log_only_environment_records_enquiries_without_smtp(): void
    {
        config(['mail.default' => 'log']);

        $this->submitEnquiry('+60 12-345 6789');

        $this->assertTrue($this->log->hasDebugThatContains('Please send the schedule.'));
        $this->assertTrue($this->log->hasDebugThatContains('+60 12-345 6789'));
        $this->assertSame(EmailStatus::Logged, SubmissionEmail::sole()->status);
        $this->assertFalse(SubmissionEmail::sole()->fallback_logged);
    }

    public function test_admin_can_distinguish_a_failed_team_email_from_a_successful_receipt(): void
    {
        config(['mail.default' => 'failover']);
        $transport = $this->createStub(TransportInterface::class);
        $transport->method('send')->willReturnCallback(function ($message, $envelope) {
            if ($message->getTo()[0]->getAddress() === 'team@example.test') {
                throw new TransportException('Rejected', 550);
            }

            return (new ArrayTransport)->send($message, $envelope);
        });
        Mail::extend('smtp', fn () => $transport);
        $this->submitEnquiry('amina@example.test');
        $submission = ContactSubmission::sole();
        $submission->replicate()->save();

        $admin = User::firstOrFail();
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        $this->actingAs($admin);
        Filament::setCurrentPanel('admin');
        Livewire::test(ManageContactSubmissions::class)
            ->assertSee('Email Status')
            ->assertSee('Team · Failed')
            ->assertSee('Visitor · Sent')
            ->assertSee('Not tracked')
            ->mountTableAction('view', $submission)
            ->assertMountedActionModalSee('team@example.test')
            ->assertMountedActionModalSee('Mail server rejected the message (550)')
            ->assertMountedActionModalSee('Saved to Laravel log');
    }

    public function test_application_emails_transition_independently_as_the_queue_runs(): void
    {
        $outbox = new ArrayTransport;
        Mail::extend('smtp', fn () => $outbox);
        Livewire::test(ApplicationForm::class)
            ->set('firstName', 'Jules')
            ->set('lastName', 'Tan')
            ->set('email', 'jules@example.test')
            ->set('phone', '0123456789')
            ->set('instrumentOrRole', 'Clarinet')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        $application = Application::sole();
        $this->assertTrue($this->log->hasInfoThatContains('Submission email queued'));
        $this->assertSame(2, $application->submissionEmails()->where('status', 'queued')->count());
        $this->assertCount(0, $outbox->messages());
        Queue::connection('database')->pop()->fire();
        $this->assertSame([EmailStatus::Sent, EmailStatus::Queued], $application->submissionEmails()->get()->pluck('status')->all());
        Queue::connection('database')->pop()->fire();
        $this->assertSame(2, $application->submissionEmails()->where('status', 'sent')->count());
        $this->assertCount(2, $outbox->messages());
        $receipt = $outbox->messages()[1]->getOriginalMessage();
        $this->assertSame('jules@example.test', $receipt->getTo()[0]->getAddress());
        $this->assertSame('We received your application', $receipt->getSubject());
        $this->assertStringContainsString('after we review it', $receipt->getTextBody());
        $this->assertStringNotContainsString('/admin/', $receipt->getHtmlBody());
    }

    public function test_queued_failure_falls_back_only_after_the_worker_gives_up(): void
    {
        $smtp = $this->createStub(TransportInterface::class);
        $outbox = new ArrayTransport;
        $smtp->method('send')->willReturnCallback(function ($message, $envelope) use ($outbox) {
            if ($message->getTo()[0]->getAddress() === 'donations@example.test') {
                throw new TransportException('Connection timed out');
            }

            return $outbox->send($message, $envelope);
        });
        Mail::extend('smtp', fn () => $smtp);
        config(['mail.admin_address' => 'donations@example.test']);
        Livewire::test(InKindDonationForm::class)
            ->set('firstName', 'Noah')
            ->set('lastName', 'Lim')
            ->set('email', 'noah@example.test')
            ->set('phone', '0130000000')
            ->set('donationType', 'instrument')
            ->set('description', 'A student clarinet with its original case.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        $job = Queue::connection('database')->pop();
        try {
            $job->fire();
            $this->fail('The transport failure should reach the worker for retry.');
        } catch (TransportException $exception) {
            $this->assertSame(EmailStatus::Queued, SubmissionEmail::where('audience', 'Team')->sole()->status);
            $this->assertFalse($this->log->hasErrorThatContains('fallback logged'));
            $job->fail($exception);
        }

        $donation = InKindDonation::sole();
        $delivery = $donation->submissionEmails()->where('audience', 'Team')->sole();
        $this->assertSame('donations@example.test', $delivery->recipient);
        $this->assertSame(EmailStatus::Failed, $delivery->status);
        $this->assertTrue($delivery->fallback_logged);
        $this->assertTrue($this->log->hasDebugThatContains('To: donations@example.test'));
        $this->assertTrue($this->log->hasErrorThatContains('fallback logged'));
        Queue::connection('database')->pop()->fire();
        $this->assertSame(EmailStatus::Sent, $donation->submissionEmails()->where('audience', 'Visitor')->sole()->status);
        $receipt = $outbox->messages()->sole()->getOriginalMessage();
        $this->assertSame('noah@example.test', $receipt->getTo()[0]->getAddress());
        $this->assertSame('team@example.test', $receipt->getReplyTo()[0]->getAddress());
        $this->assertSame('We received your donation offer', $receipt->getSubject());
        $this->assertStringContainsString('Our team will review it', $receipt->getTextBody());
        $this->assertStringNotContainsString('/admin/', $receipt->getHtmlBody());

        $donation->delete();
        $this->assertDatabaseCount('submission_emails', 2);
        $donation->forceDelete();
        $this->assertDatabaseCount('submission_emails', 0);
    }

    public function test_newsletter_welcome_is_sent_only_on_signup_or_reactivation(): void
    {
        $outbox = new ArrayTransport;
        Mail::extend('smtp', fn () => $outbox);
        $signup = fn () => Livewire::test(NewsletterForm::class)
            ->set('name', 'Amina')
            ->set('email', 'amina@example.test')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();

        $signup();
        $signup();
        $subscriber = NewsletterSubscriber::sole();
        $this->assertSame(EmailStatus::Queued, $subscriber->submissionEmails()->sole()->status);
        Queue::connection('database')->pop()->fire();
        $receipt = $outbox->messages()->sole()->getOriginalMessage();
        $this->assertSame('amina@example.test', $receipt->getTo()[0]->getAddress());
        $this->assertSame('You’re on The Band Lab mailing list', $receipt->getSubject());
        $this->assertSame(EmailStatus::Sent, $subscriber->submissionEmails()->sole()->status);

        $subscriber->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);
        $signup();
        Queue::connection('database')->pop()->fire();
        $this->assertCount(2, $outbox->messages());
        $this->assertSame(2, $subscriber->submissionEmails()->where('status', 'sent')->count());
        $subscriber->delete();
        $this->assertDatabaseCount('submission_emails', 0);
    }

    private function submitEnquiry(string $replyTo): void
    {
        Livewire::test(ContactForm::class, ['variant' => 'editorial'])
            ->set('name', 'Amina Rahman')
            ->set('replyTo', $replyTo)
            ->set('subject', 'Joining a programme')
            ->set('message', 'Please send the schedule.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('message', '')
            ->assertSet('replyTo', '')
            ->assertSet('consent', false)
            ->assertDontSee('within two working days')
            ->assertDontSee('role="status"', false)
            ->assertSee('[ Send message ]')
            ->assertDispatched('tbl-form-submitted', form: 'contact');
    }
}
