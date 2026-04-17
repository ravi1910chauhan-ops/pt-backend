<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success create receipt',
            'request' => [
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.0.id' => 'integer',
                'result.0.images' => 'string|null',
                'result.0.sku' => 'string',
                'result.0.receiptId' => 'integer',
                'result.0.warehouse' => 'array',
                'result.0.warehouse.id' => 'integer',
                'result.0.warehouse.warehouseId' => 'string',
                'result.0.expectedQuantity' => 'integer',
                'result.0.cost' => 'integer|double',
                'result.0.totalCost' => 'integer|double',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Delete tracking number with empty id',
            'request' => [
                'id' => '',
            ]
        ],
        [
            'dataComment' => 'Delete tracking number with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Delete tracking number with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
