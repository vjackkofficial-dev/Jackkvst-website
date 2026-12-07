<?php

return [
    // Keys come from .env (never commit them).
    'api_key' => env('DODO_PAYMENTS_API_KEY'),
    'webhook_key' => env('DODO_PAYMENTS_WEBHOOK_KEY'),
    'mode' => env('DODO_PAYMENTS_MODE', 'test_mode'),   // test_mode | live_mode
    'products' => [
        'monthly' => env('DODO_PRODUCT_MONTHLY'),
        'yearly' => env('DODO_PRODUCT_YEARLY'),
    ],
];
