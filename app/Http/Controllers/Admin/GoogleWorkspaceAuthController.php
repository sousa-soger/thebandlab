<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Spatie\Permission\Models\Role;
use Throwable;

class GoogleWorkspaceAuthController extends Controller
{
    public function redirect(): RedirectResponse|View
    {
        abort_unless(config('editorial.google_login'), 404);
        if (! $this->isConfigured()) {
            return $this->finishInPopup(
                successful: false,
                message: 'Google sign-in has not been configured yet. Add the Google OAuth client ID and secret to the site environment.',
            );
        }

        return Socialite::driver('google')
            ->with([
                'hd' => User::ADMIN_EMAIL_DOMAIN,
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    public function callback(): View
    {
        abort_unless(config('editorial.google_login') && $this->isConfigured(), 404);
        try {
            /** @var GoogleUser $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            Log::warning('Google Workspace admin sign-in failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->finishInPopup(
                successful: false,
                message: 'Google could not complete the sign-in. Please close the account chooser and try again.',
            );
        }

        if (! $this->isTrustedWorkspaceIdentity($googleUser)) {
            return $this->finishInPopup(
                successful: false,
                message: 'Access is limited to verified Google Workspace accounts belonging to @'.User::ADMIN_EMAIL_DOMAIN.'.',
            );
        }

        $user = $this->findOrProvisionUser($googleUser);

        if (! $user->canAccessPanel(Filament::getPanel('admin'))) {
            return $this->finishInPopup(
                successful: false,
                message: 'This Workspace account is not active or is not authorized for the admin area.',
            );
        }

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return $this->finishInPopup(successful: true);
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function isTrustedWorkspaceIdentity(GoogleUser $googleUser): bool
    {
        $raw = $googleUser->getRaw();
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $hostedDomain = Str::lower(trim((string) ($raw['hd'] ?? '')));
        $emailVerified = filter_var(
            $raw['email_verified'] ?? $raw['verified_email'] ?? false,
            FILTER_VALIDATE_BOOL,
        );

        return filled($googleUser->getId())
            && $emailVerified
            && $hostedDomain === User::ADMIN_EMAIL_DOMAIN
            && preg_match('/^[^@\s]+@'.preg_quote(User::ADMIN_EMAIL_DOMAIN, '/').'$/i', $email) === 1;
    }

    private function findOrProvisionUser(GoogleUser $googleUser): User
    {
        return DB::transaction(function () use ($googleUser): User {
            $googleId = (string) $googleUser->getId();
            $email = Str::lower(trim((string) $googleUser->getEmail()));

            $user = User::query()->where('google_id', $googleId)->first()
                ?? User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                return $user;
            }

            $user = User::query()->create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Str::password(64),
                'google_id' => $googleId,
                'is_active' => true,
            ]);

            $role = (string) config('services.google.default_admin_role', 'content_admin');
            if (! in_array($role, User::ADMIN_ROLES, strict: true)) {
                $role = 'content_admin';
            }

            Role::findOrCreate($role);
            $user->syncRoles([$role]);

            return $user;
        });
    }

    private function finishInPopup(bool $successful, ?string $message = null): View
    {
        if ($message) {
            session()->flash('google_auth_error', $message);
        }

        return view('auth.google-popup-result', [
            'redirectUrl' => $successful
                ? route('filament.admin.pages.dashboard')
                : route('filament.admin.auth.login'),
            'successful' => $successful,
        ]);
    }
}
