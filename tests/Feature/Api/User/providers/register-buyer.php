<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use Illuminate\Support\Str;
use App\Models\Profile\UserProfile;
use App\Models\Auth\User;
use App\Helpers\ConstantHelper;

$user = User::factory(['email' => 'johndoe@nosend.net', 'email_verified_at' => time()])->create();
$phoneNumber = "+12345789001";

return [
    'success' => [
        [
            'dataComment' => 'Success register case USA user',
            'request' => [
                'email' => 'new@nosend.net',
                'password' => 'Password_0',
                'confirmPassword' => 'Password_0',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'businessName' => 'Test',
                'address' => 'Test',
                'apt' => "25",
                'city' => 'LA',
                'state' => 'CA',
                'country' => UserProfile::COUNTRY_USA,
                'zip' => 33241,
                'cellPhone' => '+11234567891',
                'workPhone' => '+12345678912',
                'referralSource' => 'Lorem ipsum',
                'reasonForJoin' => 1,
                'termsAndConditions' => 1,
            ]
        ],
        [
            'dataComment' => 'Success register case non USA user',
            'request' => [
                'email' => 'new2@nosend.net',
                'password' => 'Password_0',
                'confirmPassword' => 'Password_0',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'businessName' => 'Test',
                'address' => 'Test',
                'apt' => '123',
                'city' => 'LA',
                'country' => 'CA',
                'zip' => 33241,
                'cellPhone' => '+10000000000',
                'workPhone' => '+11111111111',
                'referralSource' => 'Lorem ipsum',
                'reasonForJoin' => 1,
                'termsAndConditions' => 1,
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check registration with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'Email cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'password',
                        'message' => 'Password cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'confirmPassword',
                        'message' => 'Confirm password cannot be blank.',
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
                    ],
                    [
                        'field' => 'termsAndConditions',
                        'message' => 'Terms and conditions cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check registration with wrong type and incorrect data fields',
            'request' => [
                'email' => 123,
                'password' => 123,
                'confirmPassword' => 123,
                'firstName' => 123,
                'lastName' => 123,
                'businessName' => 123,
                'address' => 123,
                'apt' => 123,
                'city' => 123,
                'state' => 123,
                'country' => 123,
                'zip' => "test",
                'cellPhone' => 123,
                'workPhone' => 123,
                'referralSource' => 123,
                'reasonForJoin' => "test",
                'termsAndConditions' => "test",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'email',
                        'message' => 'The email must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'email',
                        'message' => 'Email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID
                    ],
                    [
                        'field' => 'password',
                        'message' => 'The password must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'password',
                        'message' => 'Password should contains at least 8 symbols with 1 upper case and 1 special character.',
                        'code' => ErrorList::PASSWORD_INVALID
                    ],
                    [
                        'field' => 'confirmPassword',
                        'message' => 'The confirm password must be a string.',
                        'code' => ErrorList::STRING_INVALID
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
                        'field' => 'termsAndConditions',
                        'message' => 'Terms and conditions must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'termsAndConditions',
                        'message' => 'The selected terms and conditions is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check registration with string too long',
            'request' => [
                'email' => 'test@nosend.net',
                'password' => $password = "Test_".Str::random(255),
                'confirmPassword' => $password,
                'firstName' => Str::random(300),
                'lastName' => Str::random(300),
                'businessName' => Str::random(300),
                'address' => Str::random(105),
                'apt' => Str::random(11),
                'city' => Str::random(55),
                'state' => 'AL',
                'country' => 'US',
                'zip' => 123,
                'cellPhone' => $phoneNumber,
                'workPhone' => $phoneNumber,
                'referralSource' => Str::random(300),
                'reasonForJoin' => 1,
                'termsAndConditions' => 1,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'password',
                        'message' => 'Password should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'firstName',
                        'message' => 'First name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'lastName',
                        'message' => 'Last name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'businessName',
                        'message' => 'Business name should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address should contain at most 100 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'apt',
                        'message' => 'Apt should contain at most 10 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'city',
                        'message' => 'City should contain at most 50 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'referralSource',
                        'message' => 'Referral source should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'The zip must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check registration with email witch already registered',
            'request' => [
                'email' => 'johndoe@nosend.net',
                'password' => 'Password_0',
                'confirmPassword' => 'Password_0',
                'firstName' => 'test',
                'lastName' => 'user',
                'address' => 'address',
                'city' => 'NY',
                'state' => 'AL',
                'country' => 'US',
                'zip' => 12345,
                'cellPhone' => $phoneNumber,
                'workPhone' => $phoneNumber,
                'referralSource' => 'test',
                'reasonForJoin' => 1,
                'termsAndConditions' => 1,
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
                ]
            ]
        ],
        [
            'dataComment' => 'Check registration if password and confirm password do not match' ,
            'request' => [
                'email' => 'test@nosend.net',
                'password' => 'Password_0',
                'confirmPassword' => 'Password_1',
                'firstName' => 'test',
                'lastName' => 'user',
                'address' => 'address',
                'city' => 'NY',
                'state' => 'AL',
                'country' => 'US',
                'zip' => 12345,
                'cellPhone' => $phoneNumber,
                'workPhone' => "+12345789005",
                'referralSource' => 'test',
                'reasonForJoin' => 1,
                'termsAndConditions' => 1,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'confirmPassword',
                        'message' => 'Confirm password must be equal to password.',
                        'code' => ErrorList::COMPARE_EQUAL
                    ],
                ]
            ]
        ]
    ]
];
