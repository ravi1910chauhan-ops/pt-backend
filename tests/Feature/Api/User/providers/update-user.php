<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Validators\ErrorList;
use Illuminate\Support\Str;

$city = 'New York';
$date = '01/01/2020';
$testAddress = 'Test Address';
$testAddress2 = 'Test Address2';
$phoneNumber = '+18645453755';
$phoneNumber2 = '+11234567000';
$socialSecurity = '222222222';
$email = 'newemail@nosend.net';

$responseType = [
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
    'result.address2' => 'string|null',
    'result.cellPhone' => 'string',
    'result.workPhone' => 'string|null',
    'result.apt' => 'string|null',
    'result.city' => 'string',
    'result.state' => 'string',
    'result.country' => 'string',
    'result.zip' => 'string',
    'result.notificationsReceiving' => 'boolean',
    'result.warehouseBinId' => 'integer|null',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

return [
    'success' => [
        [
            'dataComment' => 'Success update user with the same email, phone, social security',
            'request' => [
                'role' => User::ROLE_ADMIN,
                'firstName' => 'New User',
                'lastName' => 'New Update',
                'dateOfBirth' => $date,
                'email' => $currentEmail = 'john.doe@nosend.net',
                'socialSecurity' => $currentSS = '999999999',
                'address' => $testAddress,
                'city' => $city,
                'state' => 'AL',
                'country' => 'US',
                'zip' => $zip = '11111',
                'cellPhone' => $currentNumber = '+12345678901',
                'warehouseBinId' => 13
            ],
            'response' => [
                ['role' => User::ROLE_ADMIN],
                ['firstName' => 'New User'],
                ['lastName' => 'New Update'],
                ['email' => $currentEmail],
                ['dateOfBirth' => '2020-01-01'],
                ['socialSecurity' => $currentSS],
                ['address' => $testAddress],
                ['city' => $city],
                ['state' => 'AL'],
                ['country' => 'US'],
                ['zip' => $zip],
                ['cellPhone' => $currentNumber],
                ['warehouseBinId' => 13],
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success update user',
            'request' => [
                'role' => User::ROLE_BUYER,
                'wholesaler' => true,
                'firstName' => 'User',
                'lastName' => 'Update',
                'businessName' => 'test',
                'dateOfBirth' => $date,
                'email' => 'john.doe@nosend.net',
                'socialSecurity' => $socialSecurity,
                'address' => $testAddress,
                'address2' => $testAddress2,
                'apt' => '123',
                'city' => $city,
                'state' => 'AL',
                'country' => 'US',
                'zip' => '12345',
                'cellPhone' => $phoneNumber,
                'workPhone' => $phoneNumber,
                'notificationsReceiving' => true,
                'referralSource' => 'Test',
                'reasonForJoin' => 1,
                // for buyer role we do not allow to change the field warehouse_bin_id so it will be changed to null
                'warehouseBinId' => 12,
            ],
            'response' => [
                ['role' => User::ROLE_BUYER],
                ['wholesaler' => true],
                ['firstName' => 'User'],
                ['lastName' => 'Update'],
                ['businessName' => 'test'],
                ['dateOfBirth' => '2020-01-01'],
                ['socialSecurity' => $socialSecurity],
                ['address' => $testAddress],
                ['address2' => $testAddress2],
                ['apt' => '123'],
                ['city' => $city],
                ['state' => 'AL'],
                ['country' => 'US'],
                ['zip' => '12345'],
                ['cellPhone' => $phoneNumber],
                ['workPhone' => $phoneNumber],
                ['notificationsReceiving' => true],
                // for buyer role we do not allow to change the field warehouse_bin_id so it will be changed to null
                ['warehouseBinId' => null],
            ],
            'responseType' => $responseType
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check update user with empty fields',
            'request' => [
                'role' => '',
                'firstName' => '',
                'lastName' => '',
                'email' => '',
                'address2' => '',
//                'zip' => '',
//                'cellPhone' => '',
                'warehouseBinId' => '',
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
                        'field' => 'email',
                        'message' => 'Email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
//                    [
//                        'field' => 'address',
//                        'message' => 'Address cannot be blank.',
//                        'code' => ErrorList::REQUIRED_VALUE,
//                    ],
//                    [
//                        'field' => 'city',
//                        'message' => 'City cannot be blank.',
//                        'code' => ErrorList::REQUIRED_VALUE,
//                    ],
//                    [
//                        'field' => 'country',
//                        'message' => 'Country cannot be blank.',
//                        'code' => ErrorList::REQUIRED_VALUE,
//                    ],
//                    [
//                        'field' => 'zip',
//                        'message' => 'Zip cannot be blank.',
//                        'code' => ErrorList::REQUIRED_VALUE,
//                    ],
//                    [
//                        'field' => 'cellPhone',
//                        'message' => 'Cell phone cannot be blank.',
//                        'code' => ErrorList::REQUIRED_VALUE,
//                    ],
                ]
            ]
        ],
//        [
//            'dataComment' => 'Check update user with empty state if country is US and empty references',
//            'request' => [
//                'role' => User::ROLE_BUYER,
//                'wholesaler' => true,
//                'firstName' => 'User',
//                'lastName' => 'Update',
//                'email' => 'john.doe@nosend.net',
//                'address' => $testAddress,
//                'address2' => $testAddress2,
//                'city' => $city,
//                'state' => '',
//                'country' => 'US',
//                'zip' => '12345',
//                'cellPhone' => $phoneNumber,
//                'reasonForJoin' => 1,
//                'referralSource' => "test"
//            ],
//            'response' => [
//                'code' => 422,
//                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
//                'result' => [
//                    [
//                        'field' => 'state',
//                        'message' => 'The state field is required when country is US.',
//                        'code' => ErrorList::REQUIRED_WHEN_IS
//                    ],
//                ]
//            ]
//        ],
        [
            'dataComment' => 'Check update user with incorrect data type and value',
            'request' => [
                'role' => 'test',
                'wholesaler' => 'test',
                'firstName' => 123,
                'lastName' => 123,
                'email' => 123,
                'businessName' => 123,
                'dateOfBirth' => 'test',
                'socialSecurity' => 123,
                'state' => 123,
                'country' => 123,
                'zip' => 'test',
                'cellPhone' => 123,
                'workPhone' => 123,
                'notificationsReceiving' => 'test',
                'reasonForJoin' => "test",
                'referralSource' => 123,
                'warehouseBinId' => "sss"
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
                        'message' => 'The date of birth does not match the format m/d/Y.',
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
                    [
                        'field' => 'referralSource',
                        'message' => 'The referral source must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'reasonForJoin',
                        'message' => 'Reason for join must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'reasonForJoin',
                        'message' => 'Reason for join must be no greater than 3.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'warehouseBinId',
                        'message' => 'Warehouse bin id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                'role' => User::ROLE_BUYER,
                'wholesaler' => true,
                "firstName" => Str::random(300),
                "lastName" => Str::random(300),
                "email" => Str::random(300),
                "businessName" => Str::random(300),
                'dateOfBirth' => $date,
                'socialSecurity' => '111',
                "address" => Str::random(105),
                "address2" => Str::random(105),
                "apt" => Str::random(55),
                "city" => Str::random(55),
                'state' => 'AL',
                'country' => 'US',
                'zip' => 123456,
                'cellPhone' => $phoneNumber,
                'workPhone' => $phoneNumber,
                'notificationsReceiving' => true,
                'reasonForJoin' => 1,
                'referralSource' => Str::random(300)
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
                        'field' => 'email',
                        'message' => 'Email should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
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
                    [
                        'field' => 'referralSource',
                        'message' => 'Referral source should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique phone number and social security ',
            'request' => [
                'role' => User::ROLE_RECEIVER,
                'wholesaler' => true,
                'firstName' => 'User',
                'lastName' => 'Update',
                'email' => 'admin@nosend.net',
                'address' => $testAddress,
                'address2' => $testAddress2,
                'city' => $city,
                'country' => 'CA',
                'socialSecurity' => '111111112',
                'zip' => 12345,
                'cellPhone' => '+11234567891',
                'referralSource' => 'Test',
                'reasonForJoin' => 1,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID
                    ],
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
            'dataComment' => 'Check correct country',
            'request' => [
                'role' => User::ROLE_RECEIVER,
                'wholesaler' => true,
                'firstName' => 'User',
                'lastName' => 'Update',
                'email' => $email,
                'address' => $testAddress,
                'address2' => $testAddress2,
                'city' => $city,
                'country' => '123',
                'zip' => 12345,
                'cellPhone' => $phoneNumber2,
                'referralSource' => 'Test',
                'reasonForJoin' => 1,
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
                'role' => User::ROLE_RECEIVER,
                'wholesaler' => true,
                'firstName' => 'User',
                'lastName' => 'Update',
                'email' => $email,
                'address' => $testAddress,
                'address2' => $testAddress2,
                'city' => $city,
                'country' => 'US',
                'state' => '123',
                'zip' => 12345,
                'cellPhone' => $phoneNumber2,
                'referralSource' => 'Test',
                'reasonForJoin' => 1,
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
    'validationId' => [
        [
            'dataComment' => 'Check incorrect id ',
            'request' => [
                'role' => User::ROLE_BUYER,
                'firstName' => 'User',
                'lastName' => 'Update',
                'email' => $email,
                'address' => $testAddress,
                'city' => $city,
                'state' => 'AL',
                'country' => 'US',
                'zip' => 12345,
                'cellPhone' => $phoneNumber,
                'referralSource' => 'Test',
                'reasonForJoin' => 1,
            ]
        ],
    ]
];
