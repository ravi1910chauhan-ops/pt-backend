<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\UserToken;
use App\Models\Auth\User;
use Illuminate\Support\Str;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'johndoe@nosend.net', 'email_verified_at' => time()])->create();
$code = UserToken::factory(
    [
        'user_id' => $user->id,
        'token' => Str::random(32),
        'data' => 'johndoe2@nosend.net',
        'action' => UserToken::ACTION_CHANGE_EMAIL
    ]
)->create();

return [
    'success' => [
        [
            'dataComment' => 'Check user can successfully verify code',
            'request' => [
                'token' => $code->token
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check verification with empty token',
            'request' => [
                'token' => '',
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
            'dataComment' => 'Check verification with invalid token type',
            'request' => [
                'token' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'The token must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check verification with wrong token',
            'request' => [
                'token' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'Link is not available anymore.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ]
    ]
];
