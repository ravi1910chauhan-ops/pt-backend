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
            'dataComment' => 'Success payment list export',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.url' => 'string',
            ]
        ],
    ],
    'validationCreateDate' => [
        [
            'dataComment' => 'Export with wrong data type in createdDate parameter',
            'request' => [
                'createdDate' => 12345
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'createdDate',
                        'message' => 'The created date must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ],
        ]
    ],
];
