<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\UserToken;
use App\Validators\ErrorList;
use App\Models\Auth\User;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'johndoe@nosend.net', 'email_verified_at' => time()])->create();
$code = UserToken::factory(
    [
        'user_id' => $user->id,
        'token' => random_int(100000, 999999),
        'action' => UserToken::ACTION_VERIFICATION_CODE
    ]
)->create();


return [
    'success' => [
        [
            'dataComment' => 'Check user can successfully verify code',
            'request' => [
                'email' => 'johndoe@nosend.net',
                'code' => $code->token
            ],
            'response' => [
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.token' => 'string',
                'result.expiredAt' => 'integer',
                'result.phone' => 'string|null',
                'result.roleId' => 'string'
            ],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check verification with empty fields',
            'request' => [
                'email' => '',
                'code' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'code',
                        'message' => 'Code cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'phone',
                        'message' => 'The phone field is required when email is not present.',
                        'code' => ErrorList::REQUIRED_WHEN_NOT_PRESENT,
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check verification with incorrect data type',
            'request' => [
                'email' => 123,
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
            'dataComment' => 'Check verification with wrong data',
            'request' => [
                'email' => 'test@nosend.net',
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
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ],
    ],
];
