<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'johndoe@nosend.net', 'email_verified_at' => time()])->create();
$stringNull = 'string|null';
$city = 'New York';
$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.userId' => 'integer',
    'result.role' => 'integer',
    'result.wholesaler' => 'boolean',
    'result.firstName' => 'string',
    'result.lastName' => 'string',
    'result.businessName' => $stringNull,
    'result.address' => 'string',
    'result.apt' => $stringNull,
    'result.city' => 'string',
    'result.state' => $stringNull,
    'result.country' => 'string',
    'result.zip' => 'string',
    'result.notificationsReceiving' => 'boolean',
    'result.createdBy' => 'integer',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

return [
    'success' => [
        [
            'dataComment' => 'Success create buyer',
            'request' => [
                'role' => User::ROLE_BUYER,
                'wholesaler' => false,
                'email' => 'john@nosend.net',
                'firstName' => 'firstName',
                'lastName' => 'lastName',
                'address' => 'address',
                'cellPhone' => '+11234567893',
                'apt' => '123',
                'country' => 'US',
                'city' => $city,
                'state' => 'AL',
                'zip' => '12345',
                'notificationsReceiving' => false,
            ],
            'response' => [
                ['role' => User::ROLE_BUYER],
                ['firstName' => 'firstName'],
                ['lastName' => 'lastName'],
                ['address' => 'address'],
                ['apt' => '123'],
                ['city' => $city],
                ['state' => 'AL'],
                ['country' => 'US'],
                ['zip' => '12345'],
                ['createdBy' => 2],
                ['notificationsReceiving' => false]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create admin',
            'request' => [
                'role' => User::ROLE_ADMIN,
                'email' => 'adminNew@nosend.net',
                'firstName' => 'admin',
                'lastName' => 'test',
                'address' => 'address',
                'cellPhone' => '+11234567894',
                'city' => $city,
                'country' => 'CA',
                'zip' => '12345'
            ],
            'response' => [
                ['role' => User::ROLE_ADMIN],
                ['firstName' => 'admin'],
                ['lastName' => 'test'],
                ['address' => 'address'],
                ['city' => $city],
                ['country' => 'CA'],
                ['createdBy' => 2],
                ['zip' => '12345'],
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create manager',
            'request' => [
                'role' => User::ROLE_MANAGER,
                'wholesaler' => false,
                'email' => 'manager@nosend.net',
                'firstName' => 'new',
                'lastName' => 'manager',
                'address' => 'address',
                'cellPhone' => '+11234567895',
                'country' => 'US',
                'city' => $city,
                'state' => 'AL',
                'zip' => '12345',
                'notificationsReceiving' => false,
            ],
            'response' => [
                ['role' => User::ROLE_MANAGER],
                ['firstName' => 'new'],
                ['lastName' => 'manager'],
                ['address' => 'address'],
                ['city' => $city],
                ['state' => 'AL'],
                ['country' => 'US'],
                ['createdBy' => 2],
                ['zip' => '12345'],
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create receiver',
                'request' => [
                    'role' => User::ROLE_RECEIVER,
                    'wholesaler' => false,
                    'email' => 'receiver@nosend.net',
                    'firstName' => 'new',
                    'lastName' => 'receiver',
                    'address' => 'address',
                    'cellPhone' => '+11234567896',
                    'country' => 'US',
                    'city' => $city,
                    'state' => 'AL',
                    'zip' => '12345',
                    'notificationsReceiving' => false,
                ],
                'response' => [
                    ['role' => User::ROLE_RECEIVER],
                    ['firstName' => 'new'],
                    ['lastName' => 'receiver'],
                    ['address' => 'address'],
                    ['city' => $city],
                    ['state' => 'AL'],
                    ['country' => 'US'],
                    ['createdBy' => 2],
                    ['zip' => '12345'],
                ],
                'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create wholesaler',
            'request' => [
                'role' => User::ROLE_BUYER,
                'wholesaler' => true,
                'email' => 'wholesaler@nosend.net',
                'firstName' => 'new',
                'lastName' => 'wholesaler',
                'address' => 'address',
                'cellPhone' => '+11234567897',
                'city' => $city,
                'country' => 'UA',
                'zip' => '12345',
                'notificationsReceiving' => false,
            ],
            'response' => [
                ['role' => User::ROLE_BUYER],
                ['firstName' => 'new'],
                ['lastName' => 'wholesaler'],
                ['address' => 'address'],
                ['city' => $city],
                ['country' => 'UA'],
                ['createdBy' => 2],
                ['zip' => '12345'],
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create user with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'role',
                        'message' => 'Role cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'firstName',
                        'message' => 'First name cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'lastName',
                        'message' => 'Last name cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'City cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'cellPhone',
                        'message' => 'Cell phone cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'Country cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create user with incorrect data type and value',
            'request' => [
                "role" => "test",
                "wholesaler" => "test",
                "email" => 123,
                "firstName" => 123,
                "lastName" => 123,
                "businessName" => 123,
                'cellPhone' => '+11234567899',
                "address" => 123,
                "apt" => 123,
                "city" => 123,
                "state" => 123,
                "country" => 123,
                "zip" => "test",
                "notificationsReceiving" => "test"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'role',
                        'message' => 'Role must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'wholesaler',
                        'message' => 'Wholesaler must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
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
                        'field' => 'firstName',
                        'message' => 'The first name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'lastName',
                        'message' => 'The last name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'businessName',
                        'message' => 'The business name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'The address must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'apt',
                        'message' => 'The apt must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'The city must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'The state must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State should contain at most 2 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'The country must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'Country is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'The zip must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                    [
                        'field' => 'notificationsReceiving',
                        'message' => 'Notifications receiving must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                "role" => 1,
                "wholesaler" => false,
                "email" => 'adminNew@nosend.net',
                "firstName" => Str::random(300),
                "lastName" => Str::random(300),
                "businessName" => Str::random(300),
                'cellPhone' => '+11234567899',
                "address" => Str::random(105),
                "apt" => Str::random(55),
                "city" => Str::random(55),
                "state" => "AL",
                "country" => "US",
                "zip" => '12345',
                "notificationsReceiving" => true
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'firstName',
                        'message' => 'First name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'lastName',
                        'message' => 'Last name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'businessName',
                        'message' => 'Business name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address should contain at most 100 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'apt',
                        'message' => 'Apt should contain at most 10 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'City should contain at most 50 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique email',
            'request' => [
                "role" => 1,
                "wholesaler" => false,
                "email" => $user->email,
                "firstName" => 'test',
                "lastName" => 'admin',
                "address" => "address",
                'cellPhone' => '+11234567890',
                "city" => "NY",
                "state" => "AL",
                "country" => "US",
                "zip" => '12345',
                "notificationsReceiving" => true
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
