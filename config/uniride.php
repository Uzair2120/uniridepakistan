<?php

return [
    'allowed_email_domains' => array_values(array_filter(array_map(
        static fn (string $domain): string => strtolower(trim($domain)),
        explode(',', (string) env('ALLOWED_EMAIL_DOMAINS', ''))
    ))),

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@uniride.test'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'demo_password' => env('DEMO_PASSWORD'),

    'trusted_proxies' => env('TRUSTED_PROXIES', '127.0.0.1,::1'),
];
