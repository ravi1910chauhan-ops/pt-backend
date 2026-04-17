<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'list' => [
        [
            'dataComment' => 'Success warehouse list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.warehouseId' => 'string',
                'result.0.default' => 'boolean',
                'result.0.private' => 'boolean',
                'result.0.virtual' => 'boolean',
                'result.0.wholesale' => 'boolean',
                'result.0.defaultWholesale' => 'boolean',
                'result.0.totalItems' => 'integer',
                'result.0.totalCost' => 'double|integer|null',
                'result.0.address' => 'string',
                'result.0.apt' => 'string',
                'result.0.city' => 'string',
                'result.0.state' => 'string',
                'result.0.country' => 'string',
                'result.0.zip' => 'integer|string',
                'result.0.status' => 'integer',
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
