<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storefront Branding & Commerce Settings
    |--------------------------------------------------------------------------
    */
    'name' => env('STORE_NAME', 'soif'),
    'tagline' => env('STORE_TAGLINE', 'We bottled the world.'),
    'support_email' => env('STORE_SUPPORT_EMAIL', 'support@example.com'),

    'currency' => [
        'code' => env('STORE_CURRENCY_CODE', 'USD'),
        'symbol' => env('STORE_CURRENCY_SYMBOL', '$'),
    ],

    'shipping' => [
        'delivery_fee' => (float) env('STORE_DELIVERY_FEE', 4.99),
        'free_delivery_threshold' => (float) env('STORE_FREE_DELIVERY_THRESHOLD', 40.00),
    ],

    'inventory' => [
        'low_stock_threshold' => (int) env('STORE_LOW_STOCK_THRESHOLD', 10),
    ],

    'admin' => [
        'name' => env('ADMIN_NAME', 'Store Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
