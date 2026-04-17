<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success serial list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.0.id' => 'integer',
                'result.0.serial' => 'string',
                'result.0.sku' => 'string|null',
                'result.0.receiptId' => 'integer|null',
                'result.0.buyer' => 'array|null',
                'result.0.buyer.id' => 'integer|null',
                'result.0.buyer.uid' => 'integer|null',
                'result.0.buyer.firstName' => 'string|null',
                'result.0.buyer.lastName' => 'string|null',
                'result.0.buyer.email' => 'string|null',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                'result.0.createdBy' => 'array',
                'result.0.createdBy.uid' => 'integer',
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
