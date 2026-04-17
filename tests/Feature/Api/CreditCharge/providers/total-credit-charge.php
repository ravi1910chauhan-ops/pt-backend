<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$responseType = [
        'code' => 'integer',
        'status' => 'string',
        'message' => 'string',
        'result.totalRecords' => 'integer|null',
        'result.totalAmount' => 'integer|null',
    ];

return [
    'successAdmin' => [
        [
            'dataComment' => 'Success view total charge',
            'request' => [
            ],
            'response' => [
                ['totalRecords' => 3],
                ['totalAmount' => 1300]
            ],
            'responseType' => $responseType
        ]
    ],
    'successBuyer' => [
        [
            'dataComment' => 'Success view total charge',
            'request' => [
            ],
            'response' => [
                ['totalRecords' => 3],
                ['totalAmount' => 500]
            ],
            'responseType' => $responseType
        ]
    ]
];
