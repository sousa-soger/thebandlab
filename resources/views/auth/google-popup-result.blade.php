<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>{{ $successful ? 'Signed in' : 'Sign-in unsuccessful' }} | The Band Lab</title>
</head>
<body style="margin:0;min-height:100dvh;display:grid;place-items:center;background:#111110;color:#f7f5f0;font-family:Inter,ui-sans-serif,system-ui,sans-serif;color-scheme:dark">
    <main style="max-width:26rem;width:calc(100% - 2rem);padding:2.25rem 2rem;text-align:center;background:#181816;border:1px solid #2e2d2a;border-top:2px solid #e1c294;border-radius:12px">
        <div style="display:inline-flex;align-items:center;justify-content:center;margin-bottom:1.25rem;color:#e1c294">
            <svg width="32" height="28" viewBox="0 0 38 34" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" aria-hidden="true">
                <path d="M3 14v6m6-12v18m6-23v28m6-20v12m6-17v22m6-15v8" />
            </svg>
        </div>
        <h1 style="font-size:1.375rem;font-weight:550;letter-spacing:-0.03em;margin:0 0 .625rem">
            {{ $successful ? 'Signed in successfully' : 'Unable to sign in' }}
        </h1>
        <p style="margin:0;color:#aba9a4;font-size:.9375rem;line-height:1.5">Returning you to The Band Lab admin…</p>
        <noscript>
            <p style="margin-top:1rem"><a href="{{ $redirectUrl }}" style="color:#e1c294;font-weight:600">Continue to the admin</a></p>
        </noscript>
    </main>

    <script>
        const destination = @json($redirectUrl);

        if (window.opener && ! window.opener.closed) {
            window.opener.location.assign(destination);
            window.close();
        } else {
            window.location.replace(destination);
        }
    </script>
</body>
</html>
