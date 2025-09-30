<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://prueba-tecnica-igmcolombia-fullstack-junior-fq6r9egzk.vercel.app',
        'https://prueba-tecnica-igmcolombia-fullstac.vercel.app',
        'https://prueba-tecnica-igmcolombia-fullsta-git-f115e3-rik4rd0s-projects.vercel.app',
        'https://prueba-tecnica-igmcolombia-fullstack-junior-6d8i3cv2a.vercel.app',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
