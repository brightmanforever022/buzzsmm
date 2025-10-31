<?php
return [
    'default' => env('PAYMENT_GATEWAY', 'stripe'),

    'gateways' => [
        // 'paypal' => [
        //     'client_id' => env('PAYPAL_CLIENT_ID'),
        //     'secret' => env('PAYPAL_SECRET'),
        // ],
        // 'stripe' => [
        //     'api_key' => env('STRIPE_API_KEY'),
        // ],
        'razorpay' => [
            'key_id' => env('RAZORPAY_KEY_ID'),
            'key_secret' => env('RAZORPAY_KEY_SECRET'),
        ],
    ],
];
