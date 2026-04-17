<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ConstantHelper;

$userNotConfirmed = User::factory()->create([
    'email' => 'notConfirmed@nosend.net',
    'password' => Hash::make('Password_0'),
    'email_verified_at' => null
]);
$userBlocked = User::factory()->create([
    'email' => 'block@nosend.net',
    'password' => Hash::make('Password_0'),
    'email_verified_at' => null,
    'status' => User::STATUS_BLOCKED
]);
$unprocessableEntity = 'Unprocessable Entity';
$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.expiredAt' => 'integer|null',
    'result.token' => 'string|null',
    'result.phone' => 'string|null'
];

return [
    'loginFirst' => [
        [
            'dataComment' => 'Check user can successfully login first time',
            'request' => [
                'email' => 'admin@nosend.net',
                'password' => 'Password_0',
            ],
            'response' => [
            ],
            'responseType' => $responseType,
        ]
    ],
    'loginSuccess' => [
        [
            'dataComment' => 'Check user can successfully login',
            'request' => [
                'email' => 'testLogin@nosend.net',
                'password' => 'Password_0',
            ],
            'response' => [
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.expiredAt' => 'integer|null',
                'result.token' => 'string|null',
                'result.phone' => 'string|null',
                'result.roleId' => 'string'
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check login with empty fields',
            'request' => [
                'email' => '',
                'password' => '',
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
                    [
                        'field' => 'password',
                        'message' => 'Password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check login with invalid data',
            'request' => [
                'email' => 'notExist@nosend.net',
                'password' => 'passWORD1',
            ],
            'response' => [
                'code' => 422,
                'message' => $unprocessableEntity,
                'result' => [
                    [
                        'message' => 'Incorrect email address and/or password',
                        'code' => ErrorList::CREDENTIALS_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check invalid data types',
            'request' => [
                'email' => 122121212,
                'password' => 123123213123,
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
                    [
                        'field' => 'password',
                        'message' => 'The password must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check login with blocked user',
            'request' => [
                'email' => 'blocked@nosend.net',
                'password' => 'Password_0',
            ],
            'response' => [
                'code' => 422,
                'message' => $unprocessableEntity,
                'result' => [
                    [
                        'message' => 'User is blocked',
                        'code' => ErrorList::ENTITY_BLOCKED,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check login if user did not confirm email',
            'request' => [
                'email' => $userNotConfirmed->email,
                'password' => 'Password_0',
            ],
            'response' => [
                'code' => 422,
                'message' => $unprocessableEntity,
                'result' => [
                    [
                        'message' => 'Email is not confirmed',
                        'code' => ErrorList::EMAIL_NOT_CONFIRMED,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check login for blocked user',
            'request' => [
                'email' => $userBlocked->email,
                'password' => 'Password_0',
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
