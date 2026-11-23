<?php

return [
    'password_only' => env('SIGN_IN', true) === false && env('2FA', true) === false,
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@thebandlab.com'),
    'admin_enabled' => env('ADMIN_BACKDOOR', false) === true,
];
