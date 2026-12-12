<?php

namespace App\Auth;

use App\Models\User;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class PasswordLogin extends Login
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([$this->getPasswordFormComponent()]);
    }

    public function authenticate(): ?LoginResponse
    {
        abort_unless(config('editorial.admin_enabled') && config('editorial.password_login') && config('editorial.password_only'), 404);
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data = $this->form->getState();
        $password = config('editorial.admin_password');
        $user = User::where('email', config('editorial.admin_email'))->first();
        if (! is_string($password) || $password === '' || ! hash_equals($password, $data['password'])
            || ! $user?->canAccessPanel(Filament::getCurrentPanel())) {
            throw ValidationException::withMessages(['data.password' => 'The password could not be verified.']);
        }

        Filament::auth()->login($user);
        session()->regenerate();

        return app(LoginResponse::class);
    }
}
