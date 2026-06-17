<?php

return [

    'frontend_url' => env('FRONTEND_URL', 'http://localhost:3000'),

    'otp' => [
        'length' => 5,
        'ttl_minutes' => 2,
        'rate_limit' => 3,
        'rate_limit_window_minutes' => 10,
    ],

    'orders' => [
        'pending_ttl_minutes' => 30,
        'public_id_prefix' => 'ORD-',
    ],

    'payment' => [
        'sandbox' => env('PAYMENT_SANDBOX', true),
        'zarinpal' => [
            'merchant_id' => env('ZARINPAL_MERCHANT_ID', ''),
            'sandbox' => env('ZARINPAL_SANDBOX', true),
        ],
    ],

    'sms' => [
        'driver' => env('SMS_DRIVER', 'log'),
    ],

    'seed' => [
        'admin_phone' => env('SEED_ADMIN_PHONE', '09120000000'),
    ],

];
