<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;

$user = User::factory([
    'email' => 'johndoe@nosend.net',
    'email_verified_at' => time(),
    'phone_verified_at'=> time()])->create();

$user2 = User::factory([
    'email' => 'newUser@nosend.net',
    'email_verified_at' => time(),
    'phone_verified_at'=> null])->create();
$user2->profile->update(['cell_phone' => '+19292369168']);
$profile = $user2->profile;

$admin = User::find(UsersTableSeeder::DEFAULT_ADMIN);


return [
    'success' => [
        [
            'dataComment' => 'Check user can send verification code',
            'request' => [
                'email' => $user->email,
                'method' => 'email'
            ],
        ],
        [
            'dataComment' => 'Check user can send verification code',
            'request' => [
                'phone' => (string)$profile->cell_phone,
                'method' => 'phone'
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check send code with incorrect method',
            'request' => [
                'email' => $user->email,
                'method' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'method',
                        'message' => 'The method must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'method',
                        'message' => 'The selected method is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check send code with empty fields',
            'request' => [
                'email' => '',
                'method' => ''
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
                        'field' => 'method',
                        'message' => 'Method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check send code with incorrect email',
            'request' => [
                'email' => 123,
                'method' => 'email'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'email',
                        'message' => 'The email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check send code with invalid email',
            'request' => [
                'email' => 'test@nosend.net',
                'method' => 'email'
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
            'dataComment' => 'Check send code with empty phone',
            'request' => [
                'email' => $user->email,
                'method' => 'phone',
                'phone' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'phone',
                        'message' => 'The phone field is required when method is phone.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check send code with incorrect phone',
            'request' => [
                'email' => $user->email,
                'method' => 'phone',
                'phone' => 123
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
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check send code with non USA phone',
            'request' => [
                'email' => $user->email,
                'method' => 'phone',
                'phone' => "+12345678908"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'phone',
                        'message' => 'Phone is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ],
            ],
        ],
    ],
    'validationPhone3Times' => [
        [
            'dataComment' => 'Check send code more then 3 times',
            'request' => [
                'phone' => $profile->cell_phone,
                'method' => 'phone'
            ],
            'response' => [
                'code' => 429,
                'message' => 'Too Many Requests',
                'result' => "You cannot send more than 3 codes to an unverified phone number. Please verify your login by email and verify your phone number in your profile."
                ],
            ],
        ]
];
