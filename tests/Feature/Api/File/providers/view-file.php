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
            'dataComment' => 'Success view file',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.url' => 'string',
                'result.urlModified' => 'string|null',
                'result.filename' => 'string',
                'result.filesize' => 'integer',
                'result.filesizeModified' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Delete file with incorrect id type',
            'request' => [
                'id' => 'test',
            ]
        ],
        [
            'dataComment' => 'Delete file with not exist id',
            'request' => [
                'id' => 99999,
            ]
        ]
    ]
];
