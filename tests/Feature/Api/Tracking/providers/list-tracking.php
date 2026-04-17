<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$anyString = 'string|null';

return [
    'success' => [
        [
            'dataComment' => 'Success tracking number list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.0.id' => 'integer',
                'result.0.trackingNumber' => 'string',
                'result.0.received' => 'boolean',
                'result.0.verified' => 'boolean',
                'result.0.errors' => 'boolean',
                'result.0.reward' => 'boolean',
                'result.0.rejected' => 'boolean',
                'result.0.notes' => 'string|null',
                'result.0.courierLogo' => $anyString,
                'result.0.createdBy' => 'array|null',
                'result.0.orderNumber' => $anyString,
                'result.0.orderAmount' => 'double|integer|null',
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
