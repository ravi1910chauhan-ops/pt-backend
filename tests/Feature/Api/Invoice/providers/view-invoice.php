<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success view item',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.id' => 'integer',
                'result.buyer' => 'array',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'string|null',
                'result.buyer.lastName' => 'string|null',
                'result.buyer.email' => 'string',
                'result.status' => 'integer|null',
                'result.warehouse' => 'array',
                'result.warehouse.id' => 'integer',
                'result.warehouse.warehouseId' => 'string',
                'result.trackingNumbers' => 'array',
                'result.items' => 'array',
                'result.items.0.id' => 'integer',
                'result.items.0.invoiceId' => 'integer',
                'result.items.0.itemId' => 'integer',
                'result.items.0.title' => 'string',
                'result.items.0.sku' => 'string',
                'result.items.0.upc' => 'string',
                'result.items.0.logo' => 'array',
                'result.items.0.quantity' => 'integer',
                'result.items.0.price' => 'integer|float|double',
                'result.items.0.serials' => 'array',
                'result.items.0.serialRequired' => 'boolean',
                'result.items.0.requiredSerialLength' => 'integer',
                'result.items.0.createdAt' => 'integer',
                'result.items.0.updatedAt' => 'integer',
                'result.total' => 'integer',
                'result.itemsCount' => 'integer|number',
                'result.itemsQuantity' => 'integer|number',
                'result.dueDate' => 'integer',
                'result.notes' => 'string',
                'result.createdBy' => 'array',
                'result.createdBy.uid' => 'integer',
                'result.createdBy.firstName' => 'integer|null',
                'result.createdBy.lastName' => 'integer|null',
                'result.createdBy.email' => 'string',
                'result.sellercloudNumber' => 'integer|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'View invoice with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'View invoice with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'View invoice with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
