<?php

$googleLogin = env('SIGN_IN', true);
$passwordLogin = env('PASSWORD_LOGIN');
$requireAuthenticator = env('2FA', true) !== false;

return [
    'google_login' => $googleLogin === true,
    'password_login' => $passwordLogin === null || $passwordLogin === true,
    'require_authenticator' => $requireAuthenticator,
    // Preserve the original single-password login only for legacy configurations.
    'password_only' => $passwordLogin === null && $googleLogin === false && ! $requireAuthenticator,
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@thebandlab.com'),
    'admin_enabled' => env('ADMIN_BACKDOOR', false) === true,
    'shop_enabled' => filter_var(env('SHOP_ENABLED', false), FILTER_VALIDATE_BOOL),
    'canonical_base' => rtrim((string) env('CANONICAL_URL', 'https://thebandlab.com'), '/'),
    'default_og_image' => env('DEFAULT_OG_IMAGE', 'assets/v2/gallery/acg-concert.jpg'),
    'org_logo' => env('ORG_LOGO_URL', 'assets/v2/labbie.png'),
    'analytics' => [
        'ga4_id' => env('ANALYTICS_GA4_ID'),
        'plausible_domain' => env('ANALYTICS_PLAUSIBLE_DOMAIN'),
    ],
    'donation_bank' => [
        'account_name' => env('DONATION_ACCOUNT_NAME', ''),
        'bank_name' => env('DONATION_BANK_NAME', ''),
        'account_number' => env('DONATION_ACCOUNT_NUMBER', ''),
    ],
];
