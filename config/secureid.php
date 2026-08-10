<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SecureID API Key
    |--------------------------------------------------------------------------
    |
    | This is your API key from your SecureID dashboard.
    |
    */
    'api_key' => env('SECUREID_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | Set to true if you are using the sandbox environment.
    | Set to false for live production.
    |
    */
    'sandbox' => env('SECUREID_SANDBOX', true),
];
