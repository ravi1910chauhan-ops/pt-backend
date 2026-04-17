<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use App\Helpers\ConstantHelper;

$randomPassword = Str::random(300);

return [
    'success' => [
        [
            'dataComment' => 'Successfully change user password',
            'request' => [
                'newPassword' => 'Password_1',
                'confirmNewPassword' => 'Password_1',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check reset password with empty fields',
            'request' => [
                'newPassword' => '',
                'confirmNewPassword' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'confirmNewPassword',
                        'message' => 'Confirm new password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'newPassword',
                        'message' => 'New password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password with too long passwords',
            'request' => [
                'newPassword' => $randomPassword.'P.',
                'confirmNewPassword' => $randomPassword.'P.',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'newPassword',
                        'message' => 'New password should contain at most 255 character(s).',
                        'code'=> ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password for diff confirm passwords',
            'request' => [
                'newPassword' => 'Password_0',
                'confirmNewPassword' => 'Password_1',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'confirmNewPassword',
                        'message' => 'Confirm new password must be equal to new password.',
                        'code'=> ErrorList::COMPARE_EQUAL,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check reset password with invalid password field',
            'request' => [
                'newPassword' => '123',
                'confirmNewPassword' => '123'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'newPassword',
                        'message' => 'New password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ]
                ],
            ],
        ],
        [
            'dataComment' => 'Check reset password with invalid data type',
            'request' => [
                'newPassword' => 12345678,
                'confirmNewPassword' => 12345678
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'newPassword',
                        'message' => 'The new password must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' =>'newPassword',
                        'message' => 'New password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ],
                    [
                        'field' =>'confirmNewPassword',
                        'message' => 'The confirm new password must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ]
                ]
            ],
        ]
    ]
];
