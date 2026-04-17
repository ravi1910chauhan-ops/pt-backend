<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'list' => [
        [
            'dataComment' => 'Success sellercloud log list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.entityId' => 'integer',
                'result.0.status' => 'integer',
                'result.0.entityType' => 'integer',
                'result.0.method' => 'integer',
                'result.0.info' => 'array|null',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
        [
            'dataComment' => 'Success filters apply',
            'request' => [
                'status' => '1,2',
                'entityType' => '2,3',
                'itemIds' => '2,3',
                'entityId' => '12345',
                'createdAt' => '1711022624,1711148624'
            ],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                '_meta' => 'array',
            ]
        ],
    ]
];
