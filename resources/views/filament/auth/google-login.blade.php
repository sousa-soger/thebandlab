@if (blank($this->userUndertakingMultiFactorAuthentication ?? null))
    <div class="space-y-4" wire:ignore>
        @if (session('google_auth_error'))
            <div
                role="alert"
                class="rounded-lg border border-danger-500/30 bg-danger-50 px-4 py-3 text-sm text-danger-700 dark:bg-danger-500/10 dark:text-danger-300"
            >
                {{ session('google_auth_error') }}
            </div>
        @endif

        <div class="flex items-center gap-3 text-xs font-medium uppercase tracking-widest text-gray-400">
            <span class="h-px flex-1 bg-gray-200 dark:bg-white/10"></span>
            <span>or</span>
            <span class="h-px flex-1 bg-gray-200 dark:bg-white/10"></span>
        </div>

        <a
            href="{{ route('admin.auth.google.redirect') }}"
            onclick="return window.openTblGoogleLogin(event, this.href)"
            class="flex w-full items-center justify-center gap-3 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 dark:focus:ring-offset-gray-900"
        >
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M17.64 9.205c0-.638-.057-1.252-.164-1.841H9v3.481h4.844a4.14 4.14 0 0 1-1.797 2.716v2.259h2.909c1.702-1.567 2.684-3.875 2.684-6.615Z"/>
                <path fill="#34A853" d="M9 18c2.43 0 4.468-.806 5.956-2.18l-2.909-2.259c-.806.54-1.836.859-3.047.859-2.344 0-4.328-1.585-5.037-3.714H.956v2.332A9 9 0 0 0 9 18Z"/>
                <path fill="#FBBC05" d="M3.963 10.706A5.41 5.41 0 0 1 3.681 9c0-.592.102-1.168.282-1.706V4.962H.956A9 9 0 0 0 0 9c0 1.452.347 2.827.956 4.038l3.007-2.332Z"/>
                <path fill="#EA4335" d="M9 3.58c1.321 0 2.507.454 3.44 1.346l2.581-2.581C13.464.892 11.426 0 9 0A9 9 0 0 0 .956 4.962l3.007 2.332C4.672 5.165 6.656 3.58 9 3.58Z"/>
            </svg>
            <span>Continue with Google</span>
        </a>

        <p class="text-center text-xs leading-5 text-gray-500 dark:text-gray-400">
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
@endif
