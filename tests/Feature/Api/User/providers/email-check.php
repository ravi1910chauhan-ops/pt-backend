<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'user@nosend.net',
    'password' => Hash::make('Password_0'),
    'email_verified_at' => time()])->create();

return [
    'emailCheckSuccess' => [
        [
            'dataComment' => 'Check if email is free',
            'request' => [
                'email' => 'new@nosend.net',
            ],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check email with empty field',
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
            'dataComment' => 'Check email with wrong data type',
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
            'dataComment' => 'Check email with existing email',
            'request' => [
                'email' => $user->email,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email has been already taken',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ]
                ],
            ],
        ],
    ]
];
