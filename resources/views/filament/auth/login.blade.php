@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/workspace/login.css') }}?v={{ substr(hash_file('sha256', public_path('assets/workspace/login.css')), 0, 16) }}">
@endpush

<div class="tbl-login">
    <aside class="login-cover" aria-label="The Band Lab">
        <div class="login-brand">
            <svg width="38" height="34" viewBox="0 0 38 34" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" aria-hidden="true">
                <path d="M3 14v6m6-12v18m6-23v28m6-20v12m6-17v22m6-15v8"/>
            </svg>
            The Band Lab
        </div>
        <div class="login-art" aria-hidden="true">
            <svg viewBox="0 0 800 220" preserveAspectRatio="none" fill="none" stroke="currentColor">
                @for ($i = 0; $i < 5; $i++)
                    <path d="M-10 {{ 65 + 18 * $i }} C260 {{ 330 - 12 * $i }} 530 {{ -100 + 34 * $i }} 810 {{ 80 + 10 * $i }}"/>
                @endfor
            </svg>
        </div>
        <p class="login-title">Content <em>Workspace<span>.</span></em></p>
    </aside>

    <main class="login-panel" id="fi-main-content">
        <a href="{{ url('/') }}" class="login-return">
            Back to website
            <x-heroicon-o-arrow-up-right aria-hidden="true" width="16" height="16" />
        </a>

        <div class="login-form">
            <header>
                <h1>{{ $this->getHeading() }}</h1>
                <p>{{ $this->getSubheading() ?? (config('editorial.password_only') ? 'Enter your password to access the workspace.' : 'Use your Band Lab account to continue.') }}</p>
            </header>

            @if (config('editorial.password_login'))
                {{ $this->content }}
            @endif

            @if (blank($this->userUndertakingMultiFactorAuthentication))
                @include('filament.auth.google-login')
            @endif

            <x-filament-actions::modals />
        </div>
    </main>
</div>
