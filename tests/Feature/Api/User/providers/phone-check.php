<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'user@nosend.net'])->create();
$profile = UserProfile::factory([
    'user_id' => $user->id,
    'cell_phone' => '+12345678901'])->create();

return [
    'phoneCheckSuccess' => [
        [
            'dataComment' => 'Check if phone is free',
            'request' => [
                'phone' => '+12345678910',
            ],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check phone with empty fields',
            'request' => [
                'phone' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'phone',
                        'message' => 'Phone cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check phone with invalid value',
            'request' => [
                'phone' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'phone',
                        'message' => 'The phone must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'phone',
                        'message' => 'Phone must be in the format +XXXXXXXXXXX',
                        'code' => ErrorList::PHONE_NUMBER_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check login with already existing phone',
            'request' => [
                'phone' => $profile->cell_phone
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'phone',
                        'message' => 'Phone has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ]
                ],
            ],
        ],
    ]
];
