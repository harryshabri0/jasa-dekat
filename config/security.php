<?php

return [
    'headers' => [
        'enabled' => env('SECURITY_HEADERS_ENABLED', true),

        'csp' => [
            'enabled' => env('SECURITY_CSP_ENABLED', true),
            'value' => env('SECURITY_CSP', implode('; ', [
                "default-src 'self'",
                "base-uri 'self'",
                "object-src 'none'",
                "frame-ancestors 'self'",
                "form-action 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://www.googletagmanager.com",
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
                "font-src 'self' https://fonts.gstatic.com data:",
                "img-src 'self' data: blob: https://www.google-analytics.com https://www.googletagmanager.com",
                "connect-src 'self' https://www.google-analytics.com https://region1.google-analytics.com https://analytics.google.com",
            ])),
        ],

        'hsts' => [
            'enabled' => env('SECURITY_HSTS_ENABLED', false),
            'value' => env('SECURITY_HSTS', 'max-age=31536000; includeSubDomains'),
        ],
    ],
];
