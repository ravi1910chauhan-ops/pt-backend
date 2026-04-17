<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'list' => [
        [
            'dataComment' => 'Success credit charge list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.buyer' => 'array|null',
                'result.0.buyer.id' => 'integer',
                'result.0.buyer.uid' => 'integer',
                'result.0.buyer.firstName' => 'string',
                'result.0.buyer.lastName' => 'string',
                'result.0.buyer.email' => 'string',
                'result.0.type' => 'integer',
                'result.0.amount' => 'integer',
                'result.0.notes' => 'string',
                'result.0.createdBy' => 'array|null',
                'result.0.createdBy.uid' => 'integer',
                'result.0.createdBy.firstName' => 'string',
                'result.0.createdBy.lastName' => 'string',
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
