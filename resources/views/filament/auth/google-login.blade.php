@if (config('editorial.google_login') && filled(config('services.google.client_id')) && filled(config('services.google.client_secret')))
    <div class="login-google" wire:ignore>
        @if (session('google_auth_error'))
            <p role="alert">{{ session('google_auth_error') }}</p>
        @endif

        @if (config('editorial.password_login'))
            <div class="login-divider">or</div>
        @endif

        <a
            href="{{ route('admin.auth.google.redirect') }}"
            onclick="return window.openTblGoogleLogin(event, this.href)"
            class="login-google-button"
        >
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M17.64 9.205c0-.638-.057-1.252-.164-1.841H9v3.481h4.844a4.14 4.14 0 0 1-1.797 2.716v2.259h2.909c1.702-1.567 2.684-3.875 2.684-6.615Z"/>
                <path fill="#34A853" d="M9 18c2.43 0 4.468-.806 5.956-2.18l-2.909-2.259c-.806.54-1.836.859-3.047.859-2.344 0-4.328-1.585-5.037-3.714H.956v2.332A9 9 0 0 0 9 18Z"/>
                <path fill="#FBBC05" d="M3.963 10.706A5.41 5.41 0 0 1 3.681 9c0-.592.102-1.168.282-1.706V4.962H.956A9 9 0 0 0 0 9c0 1.452.347 2.827.956 4.038l3.007-2.332Z"/>
                <path fill="#EA4335" d="M9 3.58c1.321 0 2.507.454 3.44 1.346l2.581-2.581C13.464.892 11.426 0 9 0A9 9 0 0 0 .956 4.962l3.007 2.332C4.672 5.165 6.656 3.58 9 3.58Z"/>
            </svg>
            <span>Continue with Google</span>
        </a>

        <p>
            Use your {{ '@'.\App\Models\User::ADMIN_EMAIL_DOMAIN }} Google Workspace account.
        </p>
    </div>

    <script>
        window.openTblGoogleLogin = function (event, url) {
            const width = 520;
            const height = 680;
            const left = Math.max(0, window.screenX + ((window.outerWidth - width) / 2));
            const top = Math.max(0, window.screenY + ((window.outerHeight - height) / 2));
            const popup = window.open(
                url,
                'tbl-google-workspace-login',
                `popup=yes,width=${width},height=${height},left=${left},top=${top}`,
            );

            if (! popup) {
                return true;
            }

            event.preventDefault();
            popup.focus();

            return false;
        };
    </script>
@elseif (! config('editorial.password_login'))
    <p role="alert">Sign-in is currently unavailable. Please contact your site administrator.</p>
@endif
