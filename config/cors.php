<?php

return [
    'paths' => ['api/*', 'storage/*'],

    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    'allowed_origins' => array_values(array_unique(array_filter([
        'https://www.sretmi.com',
        'https://sretmi.com',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        env('FRONTEND_URL'),
    ]))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Accept', 'Accept-Language', 'Origin'],

    'exposed_headers' => [],

    'max_age' => 3600,

    'supports_credentials' => false,
];
