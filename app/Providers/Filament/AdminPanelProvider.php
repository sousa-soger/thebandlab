<?php

namespace App\Providers\Filament;

use App\Auth\Login;
use App\Auth\PasswordLogin;
use App\Http\Middleware\EnsureAdminEnabled;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('The Band Lab')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('1.75rem')
            ->favicon(asset('favicon.ico'))
            ->darkMode(true, isForced: true)
            ->maxContentWidth(Width::ScreenTwoExtraLarge)
            ->sidebarWidth('16.5rem')
            ->login(config('editorial.password_only') ? PasswordLogin::class : Login::class)
            ->navigationGroups([
                'Content',
                'Inbox',
                'Settings',
            ])
            ->navigationItems([
                NavigationItem::make('Content workspace')
                    ->url(fn () => route('filament.admin.workspace.index'))
                    ->group('Content')
                    ->sort(1)
                    ->icon('heroicon-o-photo'),
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): string => request()->routeIs('filament.admin.auth.login')
                    ? ''
                    : '<link rel="stylesheet" href="'.e(asset('assets/workspace/admin.css')).'?v='.substr(hash_file('sha256', public_path('assets/workspace/admin.css')), 0, 16).'">',
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('filament.topbar-site-link')->render(),
            )
            ->authenticatedRoutes(function (Panel $panel) {
                Route::middleware($panel->isMultiFactorAuthenticationRequired() ? [$panel->getMultiFactorAuthenticationRequiredMiddleware()] : [])
                    ->group(base_path('routes/workspace.php'));
            })
            ->profile()
            ->multiFactorAuthentication(config('editorial.password_only') ? [] : [
                AppAuthentication::make()
                    ->brandName('The Band Lab Admin')
                    ->codeWindow(1)
                    ->recoverable(),
            ], isRequired: config('editorial.require_authenticator'))
            ->colors([
                'primary' => Color::hex('#e1c294'),
                'gray' => Color::Stone,
                'danger' => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'info' => Color::Sky,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->middleware([EnsureAdminEnabled::class], isPersistent: true)
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
