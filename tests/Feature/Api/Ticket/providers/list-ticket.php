<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success ticket list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.buyer' => 'array',
                'result.0.buyer.id' => 'integer',
                'result.0.buyer.uid' => 'integer',
                'result.0.buyer.firstName' => 'string',
                'result.0.buyer.lastName' => 'string',
                'result.0.buyer.address' => 'string',
                'result.0.buyer.address2' => 'string',
                'result.0.buyer.apt' => 'string',
                'result.0.buyer.city' => 'string',
                'result.0.buyer.state' => 'string',
                'result.0.buyer.country' => 'string',
                'result.0.buyer.zip' => 'string',
                'result.0.buyer.cellPhone' => 'string',
                'result.0.buyer.email' => 'string',
                'result.0.buyer.wholesaler' => 'boolean',
                'result.0.employee' => 'array',
                'result.0.employee.id' => 'integer|null',
                'result.0.employee.uid' => 'integer|null',
                'result.0.employee.firstName' => 'string|null',
                'result.0.employee.lastName' => 'string|null',
                'result.0.lastMessage' => 'string',
                'result.0.types' => 'array',
                'result.0.title' => 'string',
                'result.0.description' => 'string',
                'result.0.priority' => 'integer',
                'result.0.status' => 'integer',
                'result.0.canBeDeleted' => 'boolean',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer|double',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
