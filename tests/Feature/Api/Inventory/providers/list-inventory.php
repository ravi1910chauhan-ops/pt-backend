<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success inventory adjustment list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.0.id' => 'integer',
                'result.0.images' => 'array|null',
                'result.0.title' => 'string|null',
                'result.0.upc' => 'string|null',
                'result.0.upcLink' => 'string|null',
                'result.0.sku' => 'string|null',
                'result.0.cost' => 'double|integer|null',
                'result.0.quantity' => 'integer',
                'result.0.totalCost' => 'integer',
                'result.0.notes' => 'string',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                'result.0.warehouseId' => 'string',
                'result.0.createdBy' => 'array',
                'result.0.createdBy.uid' => 'string',
                'result.0.createdBy.firstName' => 'string',
                'result.0.createdBy.lastName' => 'string',
                'result.0.createdBy.email' => 'string',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
