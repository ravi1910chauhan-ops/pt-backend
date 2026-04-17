<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

return [
    'validation' => [
        [
            'dataComment' => 'Check change email with empty fields',
            'request' => [
                'currentEmail' => '',
                'newEmail' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'currentEmail',
                        'message' => 'Current email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'newEmail',
                        'message' => 'New email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check change email with incorrect data type',
            'request' => [
                'currentEmail' => 123,
                'newEmail' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'currentEmail',
                        'message' => 'The current email must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'currentEmail',
                        'message' => 'Current email is not a valid email address.',
                        'code'=> ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' =>'newEmail',
                        'message' => 'The new email must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'newEmail',
                        'message' => 'New email is not a valid email address.',
                        'code'=> ErrorList::EMAIL_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check change email with existing email',
            'request' => [
                'currentEmail' => 'admin@nosend.net',
                'newEmail' => 'admin@nosend.net'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'newEmail',
                        'message' => 'New email has already been taken.',
                        'code'=> ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check change email with wrong current email',
            'request' => [
                'currentEmail' => 'test@nosend.net',
                'newEmail' => 'admin1@nosend.net'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'currentEmail',
                        'message' => 'Current email is invalid.',
                        'code'=> ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
