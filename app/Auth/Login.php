<?php

namespace App\Auth;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\IconPosition;

class Login extends FilamentLogin
{
    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.auth.login';

    public function authenticate(): ?LoginResponse
    {
        abort_unless(config('editorial.admin_enabled') && config('editorial.password_login') && ! config('editorial.password_only'), 404);

        return parent::authenticate();
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->prefixIcon('heroicon-o-envelope', isInline: true)
            ->autocomplete('username')
            ->placeholder('you@'.User::ADMIN_EMAIL_DOMAIN);
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->prefixIcon('heroicon-o-lock-closed', isInline: true)
            ->placeholder('Enter your password');
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->icon('heroicon-o-arrow-right')
            ->iconPosition(IconPosition::After);
    }
}
