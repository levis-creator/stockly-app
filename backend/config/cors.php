<?php

return [
    // Apply CORS to API routes and Sanctum cookie endpoint
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Allow any method in development
    'allowed_methods' => ['*'],

    // Origins allowed to call the API. Comma-separated env override supported.
    // Defaults cover common local setups: desktop, Herd domain, Android emulator.
    'allowed_origins' => array_map('trim', explode(',', env(
        'CORS_ALLOWED_ORIGINS',
        'http://localhost:8000,http://127.0.0.1:8000,http://10.0.2.2:8000,http://stockly.test'
    ))),

    'allowed_origins_patterns' => [],

    // Allow all headers in development
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Disable credentials by default. Enable only if you really need cookies/Authorization with credentials.
    'supports_credentials' => false,
];








