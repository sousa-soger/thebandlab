<?php

namespace Tests\Feature;

use App\Auth\Login;
use App\Auth\PasswordLogin;
use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\WithEnvironmentVariable;
use Tests\TestCase;

class GoogleWorkspaceAuthTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => '/admin/auth/google/callback',
            'services.google.default_admin_role' => 'content_admin',
        ]);
    }

    public function test_admin_login_offers_google_workspace_sign_in(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('assets/workspace/login.css')
            ->assertSee('Back to website')
            ->assertSee('Continue with Google')
            ->assertSee('@thebandlab.com');
    }

    public function test_login_moves_from_password_to_authenticator_without_google_button(): void
    {
        Filament::setCurrentPanel('admin');
        $user = User::firstOrFail();
        $user->update(['password' => 'example-test-password']);
        $user->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        Livewire::test(Login::class)
            ->assertSee('Continue with Google')
            ->fillForm(['email' => $user->email, 'password' => 'example-test-password'])
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertSee('Verify your identity')
            ->assertSee('Use a recovery code instead')
            ->assertDontSee('Continue with Google');

        $this->assertGuest();
    }

    #[WithEnvironmentVariable('2FA', 'false')]
    #[WithEnvironmentVariable('PASSWORD_LOGIN', 'false')]
    public function test_google_only_sign_in_reaches_admin_and_workspace_without_enrollment(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertSee('Continue with Google')
            ->assertDontSee('login-divider')
            ->assertDontSee('Email address')
            ->assertDontSee('Remember me');

        Filament::setCurrentPanel('admin');
        Livewire::test(Login::class)->call('authenticate')->assertNotFound();
        $this->assertGuest();

        Socialite::fake('google', $this->googleUser());
        $this->get('/admin/auth/google/callback')->assertOk();
        $this->assertAuthenticated();
        $this->withoutVite();
        $this->get('/admin')->assertOk();
        $this->get('/admin/site-images')->assertOk();
    }

    #[WithEnvironmentVariable('2FA', 'false')]
    public function test_optional_enrollment_keeps_both_methods_and_existing_password_challenges(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Email address')->assertSee('Continue with Google');
        $admin = User::firstOrFail();
        $admin->update(['password' => 'example-test-password']);
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        Filament::setCurrentPanel('admin');
        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'example-test-password'])
            ->call('authenticate')
            ->assertSee('Verify your identity');
        $this->assertGuest();

        Socialite::fake('google', $this->googleUser());
        $this->get('/admin/auth/google/callback')->assertOk();
        $this->get('/admin')->assertOk();
    }

    #[WithEnvironmentVariable('SIGN_IN', 'false')]
    #[WithEnvironmentVariable('2FA', 'false')]
    public function test_account_password_login_works_with_google_and_required_enrollment_off(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Email address')->assertDontSee('Continue with Google');
        $this->get('/admin/auth/google')->assertNotFound();
        $this->get('/admin/auth/google/callback')->assertNotFound();

        $admin = User::firstOrFail();
        $admin->update(['password' => 'example-test-password']);
        Filament::setCurrentPanel('admin');
        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'example-test-password'])
            ->call('authenticate')->assertHasNoErrors();
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();
        $this->get('/admin/profile')->assertOk()->assertSee('Authenticator app');
    }

    #[WithEnvironmentVariable('PASSWORD_LOGIN', 'false')]
    public function test_google_only_requires_enrollment_when_enabled_and_never_falls_back_to_password(): void
    {
        config(['services.google.client_secret' => null]);
        $this->get('/admin/login')->assertOk()
            ->assertSee('Sign-in is currently unavailable')
            ->assertDontSee('Email address')->assertDontSee('Continue with Google');
        $this->get('/admin/auth/google/callback')->assertNotFound();

        config(['services.google.client_secret' => 'google-client-secret']);
        Socialite::fake('google', $this->googleUser());
        $this->get('/admin/auth/google/callback')->assertOk();
        $this->get('/admin')->assertRedirect('/admin/multi-factor-authentication/set-up');
        $this->get('/admin/site-images')->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    #[WithEnvironmentVariable('SIGN_IN', 'false')]
    public function test_password_sign_in_can_require_enrollment_without_google(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Email address')->assertDontSee('Continue with Google');
        $this->get('/admin/auth/google')->assertNotFound();
        $this->actingAs(User::firstOrFail())->get('/admin')->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    #[WithEnvironmentVariable('SIGN_IN', 'false')]
    #[WithEnvironmentVariable('PASSWORD_LOGIN', 'false')]
    #[WithEnvironmentVariable('2FA', 'false')]
    public function test_disabling_both_methods_does_not_enable_the_legacy_password(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertSee('Sign-in is currently unavailable')
            ->assertDontSee('Continue with Google')->assertDontSee('Password');
        $this->get('/admin/auth/google/callback')->assertNotFound();
        Filament::setCurrentPanel('admin');
        Livewire::test(Login::class)->call('authenticate')->assertNotFound();
        Livewire::test(PasswordLogin::class)->call('authenticate')->assertNotFound();
        $this->assertGuest();
    }

    public function test_google_redirect_opens_the_workspace_account_chooser(): void
    {
        Socialite::fake('google');

        $this->get('/admin/auth/google')->assertRedirect();
    }

    public function test_verified_workspace_user_is_provisioned_and_signed_in(): void
    {
        Socialite::fake('google', $this->googleUser());

        $this->get('/admin/auth/google/callback')
            ->assertOk()
            ->assertSee('Signed in successfully');

        $user = User::query()->where('email', 'member@thebandlab.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-workspace-user-123', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->is_active);
        $this->assertTrue($user->hasRole('content_admin'));

        $this->get('/admin')
            ->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    public function test_google_sign_in_links_an_existing_authorized_user_without_changing_their_role(): void
    {
        $admin = User::query()->where('email', 'admin@thebandlab.com')->firstOrFail();

        Socialite::fake('google', $this->googleUser([
            'id' => 'existing-admin-google-id',
            'name' => $admin->name,
            'email' => $admin->email,
        ]));

        $this->get('/admin/auth/google/callback')->assertOk();

        $admin->refresh();

        $this->assertAuthenticatedAs($admin);
        $this->assertSame('existing-admin-google-id', $admin->google_id);
        $this->assertTrue($admin->hasRole('super_admin'));
        $this->assertFalse($admin->hasRole('content_admin'));
    }

    public function test_non_workspace_and_lookalike_google_accounts_are_rejected(): void
    {
        foreach ([
            ['personal@gmail.com', 'gmail.com'],
            ['member@thebandlab.com.attacker.test', 'thebandlab.com.attacker.test'],
            ['member@thebandlab.com', 'attacker.test'],
        ] as $index => [$email, $hostedDomain]) {
            Socialite::fake('google', $this->googleUser([
                'id' => 'rejected-google-id-'.$index,
                'email' => $email,
                'hd' => $hostedDomain,
            ]));

            $this->get('/admin/auth/google/callback')
                ->assertOk()
                ->assertSessionHas('google_auth_error');

            $this->assertGuest();
            $this->assertDatabaseMissing('users', ['google_id' => 'rejected-google-id-'.$index]);
        }
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        Socialite::fake('google', $this->googleUser([
            'id' => 'unverified-google-id',
            'email_verified' => false,
        ]));

        $this->get('/admin/auth/google/callback')
            ->assertOk()
            ->assertSessionHas('google_auth_error');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['google_id' => 'unverified-google-id']);
    }

    public function test_inactive_workspace_user_remains_blocked(): void
    {
        $admin = User::query()->where('email', 'admin@thebandlab.com')->firstOrFail();
        $admin->forceFill(['is_active' => false])->save();

        Socialite::fake('google', $this->googleUser([
            'id' => 'inactive-admin-google-id',
            'email' => $admin->email,
        ]));

        $this->get('/admin/auth/google/callback')
            ->assertOk()
            ->assertSessionHas('google_auth_error');

        $this->assertGuest();
    }

    public function test_missing_google_credentials_returns_a_configuration_message(): void
    {
        config()->set([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get('/admin/auth/google')
            ->assertOk()
            ->assertSessionHas('google_auth_error');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Email address')
            ->assertDontSee('Continue with Google')
            ->assertDontSee('Google OAuth client ID');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function googleUser(array $overrides = []): GoogleUser
    {
        return GoogleUser::fake(array_merge([
            'id' => 'google-workspace-user-123',
            'name' => 'Workspace Member',
            'email' => 'member@thebandlab.com',
            'email_verified' => true,
            'hd' => 'thebandlab.com',
        ], $overrides));
    }
}
