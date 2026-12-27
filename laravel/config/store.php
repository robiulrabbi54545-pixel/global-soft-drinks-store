<?php

return [
    'name' => env('STORE_NAME', 'soif'),
    'legal_name' => env('STORE_LEGAL_NAME', 'Global Soft Drinks Store'),
    'tagline' => env('STORE_TAGLINE', 'We bottled the world.'),
    'support_email' => env('STORE_SUPPORT_EMAIL', 'support@example.com'),
    'support_phone' => env('STORE_SUPPORT_PHONE', ''),
    'address' => env('STORE_ADDRESS', ''),

    'currency' => [
        'code' => env('STORE_CURRENCY_CODE', 'INR'),
        'symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),
    ],

    'shipping' => [
        'delivery_fee' => (float) env('STORE_DELIVERY_FEE', 49.00),
        'free_delivery_threshold' => (float) env('STORE_FREE_DELIVERY_THRESHOLD', 999.00),
    ],

    'tax' => [
        'rate' => (float) env('STORE_TAX_RATE', 0.0),
        'label' => env('STORE_TAX_LABEL', 'GST'),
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
