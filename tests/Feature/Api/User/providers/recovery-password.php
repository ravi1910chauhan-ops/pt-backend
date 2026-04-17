<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use App\Helpers\ConstantHelper;

$user = User::find(UsersTableSeeder::DEFAULT_ADMIN);

return [
    'success' => [
        [
            'dataComment' => 'Check forgot password',
            'request' => [
                'email' => $user->email,
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check forgot password with empty field',
            'request' => [
                'email' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check forgot password with invalid email',
            'request' => [
                'email' => 'emailNotExist@nosend.net',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check forgot password with not valid email and data type',
            'request' => [
                'email' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'The email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check forgot password for blocked user',
            'request' => [
                'email' => 'blocked@nosend.net'
            ],
            'response' => [
                'code' => 422,
                'message' => 'Unprocessable Entity',
                'result' => [
                    [
                        'message' => 'User is blocked',
                        'code' => ErrorList::ENTITY_BLOCKED,
                    ],
                ],
            ],
        ],
    ],
];
