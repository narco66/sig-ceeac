<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SIG-CEEAC — Configuration CORS
    |--------------------------------------------------------------------------
    | Les origines autorisées à consommer l'API REST (Bearer token).
    | En production, restreindre 'allowed_origins' aux domaines officiels CEEAC.
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost')),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Authorization', 'Accept', 'X-Requested-With', 'X-XSRF-TOKEN'],

    'exposed_headers' => ['X-RateLimit-Limit', 'X-RateLimit-Remaining'],

    'max_age' => 86400,

    'supports_credentials' => false,
];
