<?php
return [
    'public_key'  => env('AFFIRM_PUBLIC_KEY'),
    'private_key' => env('AFFIRM_PRIVATE_KEY'),
    'mode'        => env('AFFIRM_MODE', 'sandbox'),
    'locale'      => env('AFFIRM_LOCALE', 'en_US'),
    'country'     => env('AFFIRM_COUNTRY', 'USA'),
    'merchant'    => [
        'name'           => env('AFFIRM_MERCHANT_NAME', 'Your Store'),
        'confirm_url'    => env('AFFIRM_CONFIRM_URL'),
        'cancel_url'     => env('AFFIRM_CANCEL_URL'),
        // POST is recommended so you get token in body
        'confirm_action' => 'POST',
    ],
    'base_urls'   => [
        'sandbox'    => 'https://sandbox.affirm.com',
        'production' => 'https://api.affirm.com',
    ],
    'js_urls'     => [
        'sandbox'    => 'https://cdn1-sandbox.affirm.com/js/v2/affirm.js',
        'production' => 'https://cdn1.affirm.com/js/v2/affirm.js',
    ],
];
