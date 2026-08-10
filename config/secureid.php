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
    
    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL of the SecureID API.
    |
    */
    'base_url' => env('SECUREID_BASE_URL', 'https://api.yourdomain.com/api/'),
];
