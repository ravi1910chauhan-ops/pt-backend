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
            'dataComment' => 'Successfully change password',
            'request' => [
                'password' => 'Password_0',
                'newPassword' => 'Password_1',
                'confirmNewPassword' => 'Password_1',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check change password with empty fields',
            'request' => [
                'password' => '',
                'newPassword' => '',
                'confirmNewPassword' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'password',
                        'message' => 'Password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'newPassword',
                        'message' => 'New password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'confirmNewPassword',
                        'message' => 'Confirm new password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check change password with string too long',
            'request' => [
                'password' => 'Password_0',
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
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check change password for diff confirm passwords',
            'request' => [
                'password' => 'Password_0',
                'newPassword' => 'Password_1',
                'confirmNewPassword' => 'Password_2',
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
            'dataComment' => 'Check change password with invalid password field',
            'request' => [
                'password' => 'Password_0',
                'newPassword' => '123',
                'confirmNewPassword' => '123',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'newPassword',
                        'message' => 'New password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code'=> ErrorList::PASSWORD_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check change password with invalid data type',
            'request' => [
                'password' => 123,
                'newPassword' => 123,
                'confirmNewPassword' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'password',
                        'message' => 'The password must be a string.',
                        'code'=> ErrorList::STRING_INVALID,
                    ],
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
                ] ,
            ],
        ],
        [
            'dataComment' => 'Check change password with wrong current password',
            'request' => [
                'password' => '123',
                'newPassword' => 'Password_0',
                'confirmNewPassword' => 'Password_0',
            ],
            'response' => [
                'code' => 422,
                'message' => 'Unprocessable Entity',
                'result' => [
                    [
                        'field' =>'password',
                        'message' => 'Current password is invalid.',
                        'code'=> ErrorList::ENTITY_IS_WRONG,
                    ]
                ],
            ],
        ]
    ]
];
