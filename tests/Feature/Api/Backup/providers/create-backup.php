<?php

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success create backup task',
            'request' => [
            ],
            'response' => [
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.createdBy' => 'array',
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
            'dataComment' => 'Check create item with empty fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => 'Unprocessable Entity',
                'result' => [
                    [
                        'message' => 'There is already a backup for today. Please try again next day.',
                        'code' => ErrorList::CAN_CREATE_BACKUP
                    ]
                ]
            ]
        ],
    ]
];
