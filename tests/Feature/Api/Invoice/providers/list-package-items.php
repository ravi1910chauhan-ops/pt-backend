<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success package items list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.images' => 'array|null',
                'result.0.sku' => 'string',
                'result.0.invoiceId' => 'integer',
                'result.0.quantity' => 'integer|number|string',
                'result.0.price' => 'double|integer|number|string',
                'result.0.totalPrice' => 'double|integer|number|string',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check empty invoice Id',
            'request' => [
                'id' => '',
            ]
        ],
        [
            'dataComment' => 'Check invoice Id with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Check invoice Id with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
