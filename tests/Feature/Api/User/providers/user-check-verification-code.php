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
            'dataComment' => 'Check user can successfully verify code',
            'request' => [],
            'response' => [],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check verification with empty fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'code',
                        'message' => 'Code cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check verification with incorrect data type',
            'request' => [
                'code' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'code',
                        'message' => 'Code must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check verification with wrong data',
            'request' => [
                'code' => 123456
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'code',
                        'message' => 'Incorrect code. Please try again.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ],
    ],
];
