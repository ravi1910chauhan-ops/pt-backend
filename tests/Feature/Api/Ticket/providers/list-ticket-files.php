<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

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
                'result.0.url' => 'string',
                'result.0.urlModified' => 'string|null',
                'result.0.filename' => 'string',
                'result.0.filesize' => 'integer',
                'result.0.filesizeModified' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'List ticket with empty id',
            'id' => '',
            'request' => []
        ],
        [
            'dataComment' => 'Delete ticket with incorrect id type',
            'request' => [],
            'id' => 'test',
        ],
        [
            'dataComment' => 'Delete ticket with not exist id',
            'request' => [],
            'id' => 99999
        ]
    ]
];
