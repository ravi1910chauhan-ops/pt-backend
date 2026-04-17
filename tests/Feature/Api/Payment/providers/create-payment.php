<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Payment\Payment;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

$responseType = [
        'code' => 'integer',
        'status' => 'string',
        'message' => 'string',
        'result.id' => 'integer',
        'result.buyer' => 'array',
        'result.buyer.uid' => 'integer',
        'result.buyer.firstName' => 'string',
        'result.buyer.lastName' => 'string',
        'result.buyer.email' => 'string',
        'result.linkIcon' => 'string|null',
        'result.type' => 'integer',
        'result.amount' => 'double|integer|null',
        'result.echeckEmail' => 'string|null',
        'result.payToFullName' => 'string|null',
        'result.memo' => 'string|null',
        'result.achAccountNumber' => 'string|null',
        'result.routingNumber' => 'string|null',
        'result.achType' => 'integer|null',
        'result.achName' => 'string|null',
        'result.notes' => 'string|null',
        'result.receiptId' => 'integer|null',
        'result.requested' => 'integer||null',
        'result.sent' => 'integer|null',
        'result.address' => 'string|null',
        'result.address2' => 'string|null',
        'result.apt' => 'string|null',
        'result.city' => 'string|null',
        'result.state' => 'string|null',
        'result.zip' => 'integer|null',
        'result.status' => 'integer|null',
        'result.createdAt' => 'integer',
        'result.updatedAt' => 'integer',
    ];

return [
    'buyerSuccessCreatePayment' => [
        [
            'dataComment' => 'Success create payment ACH type for buyer',
            'request' => [
                'type' => Payment::TYPE_ACH,
                'amount' => $amount = 50,
                'achNumber' => $achNumber = '123',
                'routingNumber' => $routingNumber = '123',
                'achType' => $achType = Payment::ACH_TYPE_SAVING,
                'achFullName' => $achFullName = 'John Doe'
            ],
            'response' => [
                ['type' => Payment::TYPE_ACH],
                ['amount' => $amount],
                ['achAccountNumber' => $achNumber],
                ['routingNumber' => $routingNumber],
                ['achType' => $achType],
                ['achName' => $achFullName]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create payment CHECK type for buyer',
            'request' => [
                'type' => Payment::TYPE_CHECK,
                'amount' => $amount = 50,
                'address' => $address = 'test address',
                'city' => $city = 'test',
                'state' => $state = 'AL',
                'zip' => $zip = 12345
            ],
            'response' => [
                ['type' => Payment::TYPE_CHECK],
                ['amount' => $amount],
                ['address' => $address],
                ['city' => $city],
                ['state' => $state],
                ['zip' => $zip]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create payment ECHECK type for buyer',
            'request' => [
                'type' => Payment::TYPE_ECHECK,
                'amount' => $amount = 50,
                'echeckEmail' => $echeckEmail = 'test@nosend.net',
                'payToFullName' => $payToFullName = 'test'
            ],
            'response' => [
                ['type' => Payment::TYPE_ECHECK],
                ['amount' => $amount],
                ['echeckEmail' => $echeckEmail],
                ['payToFullName' => $payToFullName]
            ],
            'responseType' => $responseType
        ]
    ],
    'adminSuccessCreatePayment' => [
        [
            'dataComment' => 'Success create payment ACH type for admin',
            'request' => [
                'isCreate' => true,
                'userId' => $userId = UsersTableSeeder::USER_BUYER,
                'status' => $status = Payment::STATUS_REQUESTED,
                'type' => Payment::TYPE_ACH,
                'amount' => $amount = 50,
                'achNumber' => $achNumber = '123',
                'routingNumber' => $routingNumber = '123',
                'achType' => $achType = Payment::ACH_TYPE_SAVING,
                'achFullName' => $achFullName = 'John Doe'
            ],
            'response' => [
                ['type' => Payment::TYPE_ACH],
                ['uid' => $userId],
                ['status' => $status],
                ['amount' => $amount],
                ['achAccountNumber' => $achNumber],
                ['routingNumber' => $routingNumber],
                ['achType' => $achType],
                ['achName' => $achFullName]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create payment CHECK type for admin',
            'request' => [
                'isCreate' => true,
                'userId' => $userId = UsersTableSeeder::USER_BUYER,
                'status' => $status = Payment::STATUS_REQUESTED,
                'type' => Payment::TYPE_CHECK,
                'amount' => $amount = 50,
                'address' => $address = 'test address',
                'city' => $city = 'test',
                'state' => $state = 'AL',
                'zip' => $zip = 12345
            ],
            'response' => [
                ['type' => Payment::TYPE_CHECK],
                ['uid' => $userId],
                ['status' => $status],
                ['amount' => $amount],
                ['address' => $address],
                ['city' => $city],
                ['state' => $state],
                ['zip' => $zip]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create payment ECHECK type for admin',
            'request' => [
                'isCreate' => true,
                'userId' => $userId = UsersTableSeeder::USER_BUYER,
                'status' => $status = Payment::STATUS_REQUESTED,
                'type' => Payment::TYPE_ECHECK,
                'amount' => $amount = 50,
                'echeckEmail' => $echeckEmail = 'test@nosend.net',
                'payToFullName' => $payToFullName = 'test'
            ],
            'response' => [
                ['type' => Payment::TYPE_ECHECK],
                ['uid' => $userId],
                ['status' => $status],
                ['amount' => $amount],
                ['echeckEmail' => $echeckEmail],
                ['payToFullName' => $payToFullName]
            ],
            'responseType' => $responseType
        ]
    ],
    'accessForbiddenBuyer' => [
        [
            'dataComment' => 'Access forbidden ACH type for buyer',
            'request' => [
                'isCreate' => true,
                'userId' => $userId = UsersTableSeeder::USER_BUYER,
                'status' => $status = Payment::STATUS_REQUESTED,
                'type' => Payment::TYPE_ACH,
                'amount' => $amount = 50,
                'achNumber' => $achNumber = 'testAch',
                'routingNumber' => $routingNumber = 'testRouting',
                'achType' => $achType = Payment::ACH_TYPE_SAVING,
                'achFullName' => $achFullName = 'John Doe'
            ],
            'response' => [],
            'responseType' => []
        ]
    ],
    'validationBuyer' => [
        [
            'dataComment' => 'Check create payment without fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
            ],
            'result' => [
                [
                    'field' => 'type',
                    'message' => 'Type cannot be blank.',
                    'code' => ErrorList::REQUIRED_VALUE,
                ],
                [
                    'field' => 'amount',
                    'message' => 'Amount cannot be blank.',
                    'code' => ErrorList::REQUIRED_VALUE,
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment ACH type with empty fields',
            'request' => [
                'type' => '',
                'amount' => '',
                'achNumber' => '',
                'routingNumber' => '',
                'achType' => '',
                'achFullName' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'achNumber',
                        'message' => 'Ach number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'routingNumber',
                        'message' => 'Routing number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'Ach type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'The selected ach type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'achFullName',
                        'message' => 'The ach full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment CHECK type with empty fields',
            'request' => [
                'type' => '',
                'amount' => '',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'The address must be a string.',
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
                        'message' => 'State is invalid.',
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
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment ECHECK type with empty fields',
            'request' => [
                'type' => '',
                'amount' => '',
                'echeckEmail' => '',
                'payToFullName' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'echeckEmail',
                        'message' => 'The echeck email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'The pay to full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment with string too long data in the fields',
            'request' => [
                'amount' => 50,
                'address' => Str::random(101),
                'address2' => Str::random(101),
                'apt' => Str::random(11),
                'city' => Str::random(51),
                'state' => Str::random(3),
                'zip' => Str::random(6),
                'echeckEmail' => Str::random(266),
                'payToFullName' => Str::random(511),
                'memo' => Str::random(51),
                'achFullName' => Str::random(511),
                'notes' => Str::random(256)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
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
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'Pay to full name should contain at most 510 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'memo',
                        'message' => 'Memo should contain at most 50 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'achFullName',
                        'message' => 'Ach full name should contain at most 510 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
           ]
        ],
        [
            'dataComment' => 'Check create payment with zero amount field',
            'request' => [
                'type' => Payment::TYPE_ACH,
                'amount' => $amount = 0,
                'achNumber' => $achNumber = '123',
                'routingNumber' => $routingNumber = '123',
                'achType' => $achType = Payment::ACH_TYPE_SAVING,
                'achFullName' => $achFullName = 'John Doe'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no less than 25.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ],
               ]
            ]
        ]
    ],
    'validationAdmin' => [
        [
            'dataComment' => 'Check create payment with invalid data type in the fields',
            'request' => [
                'isCreate' => 1234,
                'userId' => 'test',
                'status' => 'test',
                'receiptId' => 'test',
                'type' => 'test',
                'amount' => 'test',
                'address' => 1234,
                'address2' => 1234,
                'apt' => 123,
                'city' => 123,
                'state' => 123,
                'zip' => 'test',
                'echeckEmail' => 123,
                'payToFullName' => 123,
                'memo' => 123,
                'achNumber' => 'test',
                'routingNumber' => 'test',
                'achType' => 'test',
                'achFullName' => 123,
                'notes' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'isCreate',
                        'message' => 'Is create must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ],
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'The selected type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no less than 25.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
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
                        'field' => 'routingNumber',
                        'message' => 'The routing number must be between 0 and 999999999 digits.',
                        'code' => ErrorList::DIGITS_BETWEEN,
                    ],
                    [
                        'field' => 'echeckEmail',
                        'message' => 'The echeck email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'The pay to full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'memo',
                        'message' => 'The memo must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'achNumber',
                        'message' => 'Ach number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'routingNumber',
                        'message' => 'Routing number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'Ach type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'The selected ach type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'achFullName',
                        'message' => 'The ach full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment with empty userId and status fields',
            'request' => [
                'isCreate' => true,
                'userId' => '',
                'status' => '',
                'type' => Payment::TYPE_ACH,
                'amount' => 50,
                'achNumber' => '123',
                'routingNumber' => '123',
                'achType' => Payment::ACH_TYPE_SAVING,
                'achFullName' => 'John Doe'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'userId',
                        'message' => 'The user id field is required when is create is true.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The status field is required when is create is true.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment with incorrect data type in userId and status fields',
            'request' => [
                'isCreate' => true,
                'userId' => 'test',
                'status' => 'test',
                'type' => Payment::TYPE_ACH,
                'amount' => 50,
                'achNumber' => '123',
                'routingNumber' => '123',
                'achType' => Payment::ACH_TYPE_SAVING,
                'achFullName' => 'John Doe'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create payment with not exist userId and status fields',
            'request' => [
                'isCreate' => true,
                'userId' => 999999,
                'status' => 999999,
                'type' => Payment::TYPE_ACH,
                'amount' => 50,
                'achNumber' => '123',
                'routingNumber' => '123',
                'achType' => Payment::ACH_TYPE_SAVING,
                'achFullName' => 'John Doe'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'userId',
                        'message' => 'User id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
