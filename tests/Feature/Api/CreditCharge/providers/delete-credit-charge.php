<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\CreditCharge\CreditCharge;

/** @var CreditCharge $creditCharge */
$creditCharge = CreditCharge::factory()->create();

return [
    'success' => [
        [
            'dataComment' => 'Success credit charge delete',
            'request' => [
                'id' => $creditCharge->id
            ],
            'response' => [],
            'responseType' => []
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Delete credit charge with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'Delete credit charge with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Delete credit charge with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
