<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MoMo test configuration (v2)
    |--------------------------------------------------------------------------
    |
    | Default values below are MoMo public test credentials commonly used in docs.
    | You should override them in .env for your own environment.
    |
    */
    'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
    'partner_code' => env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529'),
    'access_key' => env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j'),
    'secret_key' => env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa'),

    // Default request type for test environment
    'request_type' => env('MOMO_REQUEST_TYPE', 'payWithATM'),
    'lang' => env('MOMO_LANG', 'vi'),
];

