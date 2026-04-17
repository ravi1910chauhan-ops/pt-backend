<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Payment\Payment;
use App\Validators\ErrorList;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

return [
    'success' => [
        [
            'dataComment' => 'Success update payment',
            'request' => [
                'userId' => $userId = UsersTableSeeder::USER_BUYER,
                'type' => Payment::TYPE_ACH,
                'receiptId' => $receiptId = ReceivingTableSeeder::ITEM_1,
                'status' => $status = Payment::STATUS_REQUESTED,
                'amount' => $amount = 25,
                'address' => $address = 'test',
                'city' => $city = 'test',
                'state' => $state = 'AL',
                'zip' => $zip = 12345,
                'echeckEmail' => $echeckEmail = 'test@nosend.net',
                'payToFullName' => $payToFullName = 'test',
                'memo' => $memo = 'test',
                'achNumber' => $achNumber = '123',
                'routingNumber' => $routingNumber = '123456789',
                'achType' => $achType = Payment::ACH_TYPE_CHECKING,
                'achFullName' => $achFullName = 'test',
                'notes' => $notes = 'test',
            ],
            'response' => [
                ['uid' => $userId],
                ['type' => Payment::TYPE_ACH],
                ['receiptId' => $receiptId],
                ['amount' => $amount],
                ['address' => $address],
                ['city' => $city],
                ['state' => $state],
                ['zip' => $zip],
                ['echeckEmail' => $echeckEmail],
                ['payToFullName' => $payToFullName],
                ['memo' => $memo],
                ['achAccountNumber' => $achNumber],
                ['routingNumber' => $routingNumber],
                ['achType' => $achType],
                ['achName' => $achFullName],
                ['notes' => $notes]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer|null',
                'result.buyer' => 'array',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'string|null',
                'result.buyer.lastName' => 'string|null',
                'result.buyer.email' => 'string',
                'result.linkIcon' => 'string|null',
                'result.type' => 'integer',
                'result.amount' => 'double|integer|null',
                'result.echeckEmail' => 'string',
                'result.payToFullName' => 'string',
                'result.memo' => 'string',
                'result.achAccountNumber' => 'string|null',
                'result.routingNumber' => 'string|null',
                'result.achType' => 'integer|null',
                'result.achName' => 'string|null',
                'result.notes' => 'string',
                'result.receiptId' => 'integer|null',
                'result.requested' => 'integer|null',
                'result.sent' => 'integer|null',
                'result.address' => 'string|null',
                'result.address2' => 'string|null',
                'result.apt' => 'string|null',
                'result.city' => 'string|null',
                'result.state' => 'string|null',
                'result.zip' => 'integer|null',
                'result.status' => 'integer|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer'
            ]
        ]
    ],
    'validationId' => [
        [
            'dataComment' => 'Check empty payment Id',
            'id' => ' ',
            'request' => [
                'userId' => UsersTableSeeder::USER_BUYER,
                'type' => Payment::TYPE_ACH,
                'receiptId' => ReceivingTableSeeder::ITEM_1,
                'status' => Payment::STATUS_REQUESTED,
                'amount' => 1,
                'address' => 'test',
                'city' => 'test',
                'state' => 'AL',
                'zip' => 12345,
                'echeckEmail' => 'test@nosend.net',
                'payToFullName' => 'test',
                'memo' => 'test',
                'achNumber' => 'test',
                'routingNumber' => 'test',
                'achType' => Payment::ACH_TYPE_CHECKING,
                'achFullName' => 'test',
                'notes' => 'test',
            ]
        ],
        [
            'dataComment' => 'Check payment Id with incorrect id type',
            'id' => 'test',
            'request' => [
                'userId' => UsersTableSeeder::USER_BUYER,
                'type' => Payment::TYPE_ACH,
                'receiptId' => ReceivingTableSeeder::ITEM_1,
                'status' => Payment::STATUS_REQUESTED,
                'amount' => 25,
                'address' => 'test',
                'city' => 'test',
                'state' => 'AL',
                'zip' => 12345,
                'echeckEmail' => 'test@nosend.net',
                'payToFullName' => 'test',
                'memo' => 'test',
                'achNumber' => 'test',
                'routingNumber' => 'test',
                'achType' => Payment::ACH_TYPE_CHECKING,
                'achFullName' => 'test',
                'notes' => 'test',
            ]
        ],
        [
            'dataComment' => 'Check payment Id with not exist id',
            'id' => 999999,
            'request' => [
                'userId' => UsersTableSeeder::USER_BUYER,
                'type' => Payment::TYPE_ACH,
                'receiptId' => ReceivingTableSeeder::ITEM_1,
                'status' => Payment::STATUS_REQUESTED,
                'amount' => 25,
                'address' => 'test',
                'city' => 'test',
                'state' => 'AL',
                'zip' => 12345,
                'echeckEmail' => 'test@nosend.net',
                'payToFullName' => 'test',
                'memo' => 'test',
                'achNumber' => 'test',
                'routingNumber' => 'test',
                'achType' => Payment::ACH_TYPE_CHECKING,
                'achFullName' => 'test',
                'notes' => 'test',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update payment with empty fields',
            'request' => [
                'userId' => "",
                'type' => "",
                'receiptId' => "",
                'status' => "",
                'amount' => "",
                'address' => "",
                'city' => "",
                'state' => "",
                'zip' => "",
                'echeckEmail' => "",
                'payToFullName' => "",
                'memo' => "",
                'achNumber' => "",
                'routingNumber' => "",
                'achType' => "",
                'achFullName' => "",
                'notes' => "",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'Ach type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'achFullName',
                        'message' => 'The ach full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'achNumber',
                        'message' => 'Ach number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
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
                        'field' => 'echeckEmail',
                        'message' => 'The echeck email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'The pay to full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'routingNumber',
                        'message' => 'Routing number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'The state must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'achType',
                        'message' => 'The selected ach type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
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
            'dataComment' => 'Check update payment with incorrect data type and value',
            'request' => [
                'userId' => 'test',
                'type' => 111,
                'receiptId' => 'test',
                'status' => 123,
                'amount' => 'test',
                'address' => 123,
                'city' => 123,
                'state' => 123,
                'zip' => 'test',
                'echeckEmail' => 111,
                'payToFullName' => 123,
                'memo' => 123,
                'achNumber' => 'test',
                'routingNumber' => 'test',
                'achType' => 123,
                'achFullName' => 123,
                'notes' => true,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'echeckEmail',
                        'message' => 'Echeck email is not a valid email address.',
                        'code' => ErrorList::EMAIL_INVALID,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'userId',
                        'message' => 'User id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no less than 25.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'achFullName',
                        'message' => 'The ach full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'achNumber',
                        'message' => 'Ach number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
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
                        'field' => 'echeckEmail',
                        'message' => 'The echeck email must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'memo',
                        'message' => 'The memo must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'The pay to full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'routingNumber',
                        'message' => 'Routing number must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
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
                        'field' => 'achType',
                        'message' => 'The selected ach type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'The selected type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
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
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                'userId' => UsersTableSeeder::USER_BUYER,
                'type' => Payment::TYPE_ACH,
                'receiptId' => ReceivingTableSeeder::ITEM_1,
                'status' => Payment::STATUS_REQUESTED,
                'amount' => 25,
                'address' => 'test',
                'city' => 'test',
                'state' => 'AL',
                'zip' => 12345,
                'echeckEmail' => 'test@nosend.net',
                'payToFullName' => Str::random(511),
                'memo' => Str::random(51),
                'achNumber' => '123',
                'routingNumber' => '123',
                'achType' => Payment::ACH_TYPE_CHECKING,
                'achFullName' => Str::random(511),
                'notes' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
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
                    ]
                ]
            ]
        ]
    ]
];
