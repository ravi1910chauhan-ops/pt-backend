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
    'validation' => [
        [
            'dataComment' => 'Check resend with empty email',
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
            'dataComment' => 'Check resend with invalid email',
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
                    [
                        'field' => 'email',
                        'message' => 'Email is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check resend with verified email',
            'request' => [
                'email' => $user->email,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'This email already verified',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ]
    ]
];
