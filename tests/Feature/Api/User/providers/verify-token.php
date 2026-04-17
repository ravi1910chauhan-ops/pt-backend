<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\UserToken;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

return [
    'validation' => [
        [
            'dataComment' => 'Check verify token with empty field',
            'request' => [
                'token' => '',
                'action' => UserToken::ACTION_CHANGE_PASSWORD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'Token cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check verify token with invalid token',
            'request' => [
                'token' => 123,
                'action' => UserToken::ACTION_CHANGE_PASSWORD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'The token must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check verify token with invalid',
            'request' => [
                'token' => '123',
                'action' => UserToken::ACTION_CHANGE_PASSWORD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'Link is not available anymore.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ],
            ],
        ],
    ],
];
