<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use App\Helpers\ConstantHelper;

$user = User::factory()->create(['email' => 'john@nosend.net']);
$token = base64_encode(hash('sha512', (Str::random(32))));
$userToken = UserToken::factory()->create(
    [
        'expires_at' => time() + config('api.expiresResetPasswordTimeLink'),
        'user_id' => $user->id,
        'action' => UserToken::ACTION_CHANGE_PASSWORD,
        'token' => $token,
    ]
);

$randomPassword = Str::random(300);

return [
    'reset' => [
        [
            'dataComment' => 'Check reset password successfully',
            'request' => [
                'resetToken' => $token,
                'password' => 'Password_0',
                'confirmPassword' => 'Password_0'
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check reset password with empty fields',
            'request' => [
                'resetToken' => '',
                'password' => '',
                'confirmPassword' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'confirmPassword',
                        'message' => 'Confirm password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'password',
                        'message' => 'Password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'resetToken',
                        'message' => 'Reset token cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password with too long passwords',
            'request' => [
                'resetToken' => $token,
                'password' => $randomPassword.'P.',
                'confirmPassword' => $randomPassword.'P.',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'password',
                        'message' => 'Password should contain at most 255 character(s).',
                        'code'=> ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' =>'confirmPassword',
                        'message' => 'Confirm password should contain at most 255 character(s).',
                        'code'=> ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password for diff confirm passwords',
            'request' => [
                'resetToken' => $token,
                'password' => 'Password_0',
                'confirmPassword' => 'Password_1',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'password',
                        'message' => 'Password must be equal to Confirm password.',
                        'code'=> ErrorList::COMPARE_EQUAL,
                    ],
                    [
                        'field' =>'confirmPassword',
                        'message' => 'Confirm password must be equal to Password.',
                        'code'=> ErrorList::COMPARE_EQUAL,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password with invalid password field',
            'request' => [
                'resetToken' => $token,
                'password' => '123',
                'confirmPassword' => '123'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'password',
                        'message' => 'Password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ],
                    [
                        'field' =>'confirmPassword',
                        'message' => 'Confirm password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check reset password with invalid data type',
            'request' => [
                'resetToken' => 12345678,
                'password' => 12345678,
                'confirmPassword' => 12345678
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'resetToken',
                        'message' => 'The reset token must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'password',
                        'message' => 'The password must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'password',
                        'message' => 'Password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ],
                    [
                        'field' =>'confirmPassword',
                        'message' => 'The confirm password must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'confirmPassword',
                        'message' => 'Confirm password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ],
                ] ,
            ],
        ],
        [
            'dataComment' => 'Check reset password with invalid token',
            'request' => [
                'resetToken' => 'test',
                'password' => 'Password_0',
                'confirmPassword' => 'Password_0'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'resetToken',
                        'message' => 'Reset token is invalid.',
                        'code'=> ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ]
    ]
];
