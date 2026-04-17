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
                'result.0.receiptId' => 'integer',
                'result.0.warehouse' => 'array',
                'result.0.warehouse.id' => 'integer',
                'result.0.warehouse.warehouseId' => 'string',
                'result.0.expectedQuantity' => 'integer|number|string',
                'result.0.cost' => 'integer|number|string',
                'result.0.totalCost' => 'double|integer',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check empty receipt Id',
            'request' => [
                'id' => '',
            ]
        ],
        [
            'dataComment' => 'Check receipt Id with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Check receipt Id with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
