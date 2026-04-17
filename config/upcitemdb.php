<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upcitemdb thrid-party API config, all options except url only required if using not free plan
    |--------------------------------------------------------------------------
    */

    'url' => env('UPCITEMDB_URL', 'null'),
    'lookup_url' => env('UPCITEMDB_LOOKUP_URL', 'null'),
    'user_key' => env('UPCITEMDB_USER_KEY', 'null'),
    'key_type' => env('UPCITEMDB_KEY_TYPE', 'null'),
];
