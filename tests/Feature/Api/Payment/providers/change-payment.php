<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Validators\ErrorList;
use Database\Seeders\PaymentTableSeeder;
use Illuminate\Support\Str;

$requested = Payment::factory()->create(['status' => 1]);
$sent = Payment::factory()->create(['status' => 3]);
$hold = Payment::factory()->create(['status' => 4]);
$void = Payment::factory()->create(['status' => 5]);
$payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
$receipt = Receipt::factory()->create(['buyer_id' => $payment->user_id]);

return [
    'success' => [
        [
            'dataComment' => 'Success update payment fields',
            'request' => [
                'type' => Payment::TYPE_ACH,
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
                'receiptId' => $receipt->id,
            ],
            'response' => [
                ['type' => Payment::TYPE_ACH],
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
                ['notes' => $notes],
                ['receiptId' => $receipt->id]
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
                'result.receiptId' => 'integer|null|string',
                'result.requested' => 'integer||null',
                'result.sent' => 'integer||null',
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
    'validation' => [
        [
            'dataComment' => 'Check edit payment ECHECK type with incorrect data type',
            'request' => [
                'type' => Payment::TYPE_ECHECK,
                'payToFullName' => 123,
                'notes' => 123,
                'checkNumber' => 'test',
                'amount' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'payToFullName',
                        'message' => 'The pay to full name must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'checkNumber',
                        'message' => 'The check number must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Edit create payment with string too long data in the fields',
            'request' => [
                'payToFullName' => Str::random(3000),
                'notes' => Str::random(3000),
                'checkNumber' => '121212121212'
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
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'checkNumber',
                        'message' => 'The check number must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with zero amount field',
            'request' => [
                'type' => Payment::TYPE_ACH,
                'amount' => 0
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no less than 25.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                ]
            ]
        ]
    ],
    'validationStatus' => [
        [
            'dataComment' => 'Check edit payment with requested status to sent',
            'id' => $requested->id,
            'request' => [
                'status' => Payment::STATUS_SENT,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with hold status to requested status',
            'id' => $hold->id,
            'request' => [
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to requested status',
            'id' => $void->id,
            'request' => [
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'You cannot edit "Void" payments.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to processing status',
            'id' => $void->id,
            'request' => [
                'status' => Payment::STATUS_PROCESSING,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'You cannot edit "Void" payments.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to hold status',
            'id' => $void->id,
            'request' => [
                'status' => Payment::STATUS_HOLD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'You cannot edit "Void" payments.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to sent status',
            'id' => $void->id,
            'request' => [
                'status' => Payment::STATUS_SENT,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'You cannot edit "Void" payments.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to requested status',
            'id' => $sent->id,
            'request' => [
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'The "Sent" payment can not be edited. Status can be changed to "Void".',
                        'code' => ErrorList::CANT_EDIT_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to processing status',
            'id' => $sent->id,
            'request' => [
                'status' => Payment::STATUS_PROCESSING,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'The "Sent" payment can not be edited. Status can be changed to "Void".',
                        'code' => ErrorList::CANT_EDIT_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to hold status',
            'id' => $sent->id,
            'request' => [
                'status' => Payment::STATUS_HOLD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'The "Sent" payment can not be edited. Status can be changed to "Void".',
                        'code' => ErrorList::CANT_EDIT_PAYMENT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check change of receiptId. receipt id should exist in the receipts table',
            'id' => $requested->id,
            'request' => [
                'receiptId' => 9999999,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check change of receiptId with different buyer',
            'id' => $requested->id,
            'request' => [
                'receiptId' => $receipt->id,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptId',
                        'message' => 'The receipt id is connected to a different Buyer.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ]
    ]
];
