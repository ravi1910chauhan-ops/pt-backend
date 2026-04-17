<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$anyNumber = 'integer|float|null';
$anyInteger = 'integer|null';
$anyString = 'string|null';

return [
    'success' => [
        [
            'dataComment' => 'Success view receiving',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.receiptType' => 'integer',
                'result.status' => 'integer',
                'result.total' => 'integer|double',
                'result.itemsCount' => 'integer|number',
                'result.itemsReceivedQuantity' => 'integer|number',
                'result.warehouse' => 'array',
                'result.warehouse.id' => 'integer',
                'result.warehouse.warehouseId' => 'string',
                'result.deliveryMethod' => 'integer',
                'result.trackingNumbers' => 'array',
                'result.items' => 'array',
                'result.items.0.id' => 'integer',
                'result.items.0.receiptId' => 'integer',
                'result.items.0.itemId' => 'integer',
                'result.items.0.receivedQuantity' => 'integer',
                'result.items.0.cost' => 'integer|null',
                'result.items.0.commission' => 'integer|null',
                'result.items.0.createdAt' => 'integer',
                'result.items.0.updatedAt' => 'integer',
                'result.buyer' => 'array',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'string',
                'result.buyer.lastName' => 'string',
                'result.buyer.email' => 'string',
                'result.createdBy' => 'array',
                'result.createdBy.uid' => 'integer',
                'result.createdBy.firstName' => 'string',
                'result.createdBy.lastName' => 'string',
                'result.createdBy.email' => 'string',
                'result.notes' => 'string',
                'result.void' => 'boolean',
                'result.active' => 'boolean',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Delete payment with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'Delete payment with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Delete payment with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
