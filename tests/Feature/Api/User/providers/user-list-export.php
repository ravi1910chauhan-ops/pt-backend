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
            'dataComment' => 'Success export user list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.url' => 'string',
            ]
        ],
    ],
    'validationRole' => [
        [
            'dataComment' => 'Export with wrong data type in role parameter',
            'request' => [
                'role' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'role',
                        'message' => 'Role must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                ]
            ],
        ],
        [
            'dataComment' => 'Export with not exist data in role parameter',
            'request' => [
                'role' => 1234567
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'role',
                        'message' => 'Role is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ],
        ]
    ],
    'validationUserId' => [
        [
            'dataComment' => 'Export with wrong data type in userId parameter',
            'request' => [
                'userId' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                ]
            ],
        ]
    ]
];
