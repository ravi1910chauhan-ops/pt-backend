<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default API Prefix
    |--------------------------------------------------------------------------
    |
    | A default prefix to use for your API routes so you don't have to
    | specify it for each group.
    |
    */

    'prefix' => env('API_PREFIX', 'rest/v1'),
    'expiresTimeLink' => 3600, // 1 hour
    'expiresAutoLoginTime' => 2592000, // 30 days
    'expiresResetPasswordTimeLink' => 86400, // 24 hours
];
