<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Str;

$address = 'Test Address';
$city = 'New York';

return [
    'success' => [
        [
            'dataComment' => 'Success update my profile',
            'request' => [
                'firstName' => 'John',
                'lastName' => 'Doe',
                'businessName' => 'test',
                'dateOfBirth' => '01/01/2020',
                'socialSecurity' => '333333333',
                'address' => $address,
                'address2' => $address,
                'apt' => '123',
                'city' => $city,
                'state' => 'AL',
                'country' => 'US',
                'zip' => '12345',
                'cellPhone' => '+18645453755',
                'workPhone' => '+18645453756',
                'notificationsReceiving' => true,
            ],
            'response' => [
                ['firstName' => 'John'],
                ['lastName' => 'Doe'],
                ['businessName' => 'test'],
                ['dateOfBirth' => '2020-01-01'],
                ['socialSecurity' => '333333333'],
                ['address' => $address],
                ['address2' => $address],
                ['apt' => '123'],
                ['city' => $city],
                ['state' => 'AL'],
                ['country' => 'US'],
                ['zip' => '12345'],
                ['cellPhone' => '+18645453755'],
                ['workPhone' => '+18645453756'],
                ['notificationsReceiving' => true],
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.userId' => 'integer',
                'result.role' => 'integer',
                'result.wholesaler' => 'boolean',
                'result.firstName' => 'string',
                'result.lastName' => 'string',
                'result.dateOfBirth' => 'string',
                'result.socialSecurity' => 'string',
                'result.businessName' => 'string|null',
                'result.address' => 'string',
                'result.address2' => 'string',
                'result.cellPhone' => 'string',
                'result.workPhone' => 'string',
                'result.apt' => 'string',
                'result.city' => 'string',
                'result.state' => 'string',
                'result.country' => 'string',
                'result.zip' => 'string',
                'result.notificationsReceiving' => 'boolean',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update my profile with empty fields',
            'request' => [
                'firstName' => '',
                'lastName' => '',
                'address' => '',
                'address2' => '',
                'city' => '',
                'country' => '',
                'zip' => '',
                'cellPhone' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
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
                        'field' => 'country',
                        'message' => 'Country cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'cellPhone',
                        'message' => 'Cell phone cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update my profile with empty state if country is US',
            'request' => [
                'wholesaler' => true,
                'firstName' => 'User',
                'lastName' => 'Update',
                'address' => $address,
                'address2' => $address,
                'city' => $city,
                'state' => '',
                'country' => 'US',
                'zip' => '12345',
                'cellPhone' => '+18645453700',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'state',
                        'message' => 'The state field is required when country is US.',
                        'code' => ErrorList::REQUIRED_WHEN_IS
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check update my profile with incorrect data type and value',
            'request' => [
                'firstName' => 123,
                'lastName' => 123,
                'businessName' => 123,
                'dateOfBirth' => 12345,
                'socialSecurity' => 123,
                'address' => 123,
                'address2' => 123,
                'apt' => 123,
                'city' => 123,
                'state' => 123,
                'country' => 123,
                'zip' => 'test',
                'cellPhone' => 123,
                'workPhone' => 123,
                'notificationsReceiving' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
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
                        'field' => 'dateOfBirth',
                        'message' => 'The format of date of birth is invalid.',
                        'code' => ErrorList::DATE_INVALID,
                    ],
                    [
                        'field' => 'dateOfBirth',
                        'message' => 'The date of birth format must be m/d/Y.',
                        'code' => ErrorList::DATE_WRONG_FORMAT,
                    ],
                    [
                        'field' => 'socialSecurity',
                        'message' => 'The social security must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'socialSecurity',
                        'message' => 'The social security must be 9 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'The address must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'address2',
                        'message' => 'The address2 must be a string.',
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
                        'field' => 'cellPhone',
                        'message' => 'The cell phone must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'cellPhone',
                        'message' => 'Cell phone must be in the format +XXXXXXXXXXX',
                        'code' => ErrorList::PHONE_NUMBER_INVALID,
                    ],
                    [
                        'field' => 'workPhone',
                        'message' => 'The work phone must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'workPhone',
                        'message' => 'Work phone must be in the format +XXXXXXXXXXX',
                        'code' => ErrorList::PHONE_NUMBER_INVALID,
                    ],
                    [
                        'field' => 'notificationsReceiving',
                        'message' => 'Notifications receiving must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                "firstName" => Str::random(300),
                "lastName" => Str::random(300),
                "businessName" => Str::random(300),
                'dateOfBirth' => '01/01/2020',
                'socialSecurity' => '222-222-222',
                "address" => Str::random(105),
                "address2" => Str::random(105),
                "apt" => Str::random(55),
                "city" => Str::random(55),
                'state' => 'AL',
                'country' => 'US',
                'zip' => '123456',
                'cellPhone' => '+18645453751',
                'workPhone' => '+18645453750',
                'notificationsReceiving' => true,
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
                        'field' => 'socialSecurity',
                        'message' => 'The social security must be 9 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address should contain at most 100 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'address2',
                        'message' => 'Address2 should contain at most 100 character(s).',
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
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'The zip must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique phone number and social security',
            'request' => [
                'firstName' => 'User',
                'lastName' => 'Update',
                'address' => $address,
                'address2' => $address,
                'city' => $city,
                'country' => 'CA',
                'socialSecurity' => '111111112',
                'zip' => '12345',
                'cellPhone' => '+11234567891'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'socialSecurity',
                        'message' => 'Social security has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID
                    ],
                    [
                        'field' => 'cellPhone',
                        'message' => 'Cell phone has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check correct country and date of birth',
            'request' => [
                'firstName' => 'User',
                'lastName' => 'Update',
                'address' =>$address,
                'address2' => $address,
                'dateOfBirth' => '01/01/2025',
                'city' => $city,
                'country' => '123',
                'zip' => '12345',
                'cellPhone' => '+11234567000'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'country',
                        'message' => 'Country is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check correct state',
            'request' => [
                'firstName' => 'User',
                'lastName' => 'Update',
                'address' => $address,
                'address2' => $address,
                'city' => $city,
                'country' => 'US',
                'state' => '123',
                'zip' => '12345',
                'cellPhone' => '+11234567000'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'state',
                        'message' => 'State should contain at most 2 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                ]
            ]
        ]
    ],
];
