<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Services\Receipt\ReceiptService;

return [
    'success' => [
        [
            'dataComment' => 'Success switch receiving',
            'request' => [
                'property' => ReceiptService::ACTIVE_FLAG,
                'value' => true,
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check empty receipt Id',
            'id' => '',
            'request' => [
                'property' => ReceiptService::ACTIVE_FLAG
            ]
        ],
        [
            'dataComment' => 'Check receipt Id with incorrect id type',
            'id' => 'test',
            'request' => [
                'property' => ReceiptService::ACTIVE_FLAG
            ],
        ],
        [
            'dataComment' => 'Check receipt Id with not exist id',
            'id' => 999999,
            'request' => [
                'property' => ReceiptService::ACTIVE_FLAG
            ],
        ]
    ]
];
