<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success inventory adjustment total',
            'request' => [],
            'response' => [
                'records' => 3,
                'quantity' => 9,
                'totalCost' => 900,
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.records' => 'integer',
                'result.quantity' => 'integer',
                'result.totalCost' => 'double|integer|null',
            ],
        ],
    ]
];
