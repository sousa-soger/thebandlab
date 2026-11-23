<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $successful ? 'Signed in' : 'Sign-in unsuccessful' }} | The Band Lab</title>
</head>
<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#09090b;color:#fafafa;font-family:Inter,ui-sans-serif,system-ui,sans-serif">
    <main style="max-width:28rem;padding:2rem;text-align:center">
        <h1 style="font-size:1.25rem;margin:0 0 .75rem">
            {{ $successful ? 'Signed in successfully' : 'Unable to sign in' }}
        </h1>
        <p style="margin:0;color:#a1a1aa">Returning you to The Band Lab admin…</p>
        <noscript>
            <p><a href="{{ $redirectUrl }}" style="color:#fff">Continue to the admin</a></p>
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
