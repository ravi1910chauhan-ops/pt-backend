<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success payment list',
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
                'result.0.buyer.firstName' => 'string',
                'result.0.buyer.lastName' => 'string',
                'result.0.buyer.email' => 'string',
                'result.0.buyer.wholesaler' => 'boolean',
                'result.0.type' => 'integer',
                'result.0.amount' => 'double|integer|null',
                'result.0.payToFullName' => 'string',
                'result.0.notes' => 'string',
                'result.0.sent' => 'integer|null',
                'result.0.status' => 'integer|null',
                'result.0.receiptId' => 'integer|null',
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
