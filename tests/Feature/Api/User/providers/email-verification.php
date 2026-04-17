<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Validators\ErrorList;
use App\Models\Auth\UserToken;
use App\Helpers\ConstantHelper;

$user = User::factory()->create(['email_verified_at' => null]);
$token = UserToken::factory()->create(
    [
        'user_id' => $user->id,
        'action' => UserToken::ACTION_EMAIL_VERIFICATION,
        'expires_at' => time() - 1,
    ]
);

return [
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
        ],
        [
            'dataComment' => 'Check verification with already verified email',
            'request' => [
                'token' => $token->token,
            ],
            'response' => [
                'code' => 422,
                'message' => 'Unprocessable Entity',
                'result' => [
                    [
                        'field' => 'token',
                        'message' => 'Link is not available anymore.',
                        'code' => ErrorList::LINK_NOT_AVAILABLE_ANYMORE,
                    ]
                ],
            ],
        ]
    ]
];
