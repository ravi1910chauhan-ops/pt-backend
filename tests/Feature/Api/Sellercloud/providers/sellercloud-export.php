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
            'dataComment' => 'Success item export',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.url' => 'string',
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
                'result.url' => 'string',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Export with wrong data types',
            'request' => [
                'status' => '5,6',
                'entityType' => '7,8',
                'createdAt' => false
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => "Status is invalid.",
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'entityType',
                        'message' => "Entity type is invalid.",
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'createdAt',
                        'message' => "The created at must be a string.",
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ]
            ],
        ]
    ],
];
