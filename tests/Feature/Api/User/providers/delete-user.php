<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;

$user = User::factory()->create();

return [
    'success' => [
        [
            'dataComment' => 'Success user delete',
            'request' => [
                'id' => $user->id
            ],
            'response' => [],
            'responseType' => []
        ]
    ],
];
