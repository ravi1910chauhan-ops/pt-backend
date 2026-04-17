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
            'dataComment' => 'Success view warehouse',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.createdBy' => 'array',
                'result.createdBy.uid' => 'integer',
                'result.createdBy.firstName' => 'string|null',
                'result.createdBy.lastName' => 'string|null',
                'result.createdBy.email' => 'string',
                'result.name' => 'string',
                'result.dbFileSize' => 'integer',
                'result.status' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'View backup with empty id',
            'request' => [
                'id' => ' ',
            ],
            'response' => []
        ],
        [
            'dataComment' => 'View backup with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
            'response' => []
        ],
        [
            'dataComment' => 'View backup with not exist id',
            'request' => [
                'id' => 99999,
            ],
            'response' => []
        ]
    ]
];
