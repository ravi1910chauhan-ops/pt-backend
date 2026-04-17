<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'list' => [
        [
            'dataComment' => 'Success invoice list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.0.id' => 'integer',
                'result.0.buyer' => 'array',
                'result.0.buyer.uid' => 'integer',
                'result.0.buyer.firstName' => 'string|null',
                'result.0.buyer.lastName' => 'string|null',
                'result.0.buyer.email' => 'string',
                'result.0.status' => 'integer|null',
                'result.0.warehouse' => 'array',
                'result.0.warehouse.id' => 'integer',
                'result.0.warehouse.warehouseId' => 'string',
                'result.0.total' => 'integer',
                'result.0.itemsCount' => 'integer|number',
                'result.0.itemsQuantity' => 'integer|number',
                'result.0.dueDate' => 'integer',
                'result.0.notes' => 'string',
                'result.0.createdBy' => 'array',
                'result.0.createdBy.uid' => 'integer',
                'result.0.createdBy.firstName' => 'integer|null',
                'result.0.createdBy.lastName' => 'integer|null',
                'result.0.createdBy.email' => 'string',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
