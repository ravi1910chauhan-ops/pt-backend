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
                'result.0.createdBy' => 'array|null',
                'result.0.createdBy.uid' => 'integer|null',
                'result.0.createdBy.firstName' => 'string|null',
                'result.0.createdBy.lastName' => 'string|null',
                'result.0.createdBy.email' => 'string|null',
                'result.0.name' => 'string',
                'result.0.dbFileSize' => 'integer',
                'result.0.status' => 'integer',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination' => 'array',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
