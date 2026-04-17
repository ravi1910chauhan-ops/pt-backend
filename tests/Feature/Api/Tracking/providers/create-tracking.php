<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\TrackingNumber\TrackingNumber;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

$tn1 = Str::random(50);
$tn2 = Str::random(50);
$tn3 = Str::random(7);
$tn4 = Str::random(7);

$buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
$admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
$manager = User::query()->where('id', UsersTableSeeder::USER_MANAGER)->firstOrFail();
$receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->firstOrFail();

TrackingNumber::factory([
    'tracking_number' => '204504820484',
    'created_by' => UsersTableSeeder::USER_BUYER,
    'buyer_id' => UsersTableSeeder::USER_BUYER,
    'created_by_buyer' => true])->create();

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.created' => 'array',
    'result.created.0.id' => 'integer',
    'result.created.0.trackingNumber' => 'string',
    'result.created.0.received' => 'boolean',
    'result.created.0.verified' => 'boolean',
    'result.created.0.errors' => 'boolean',
    'result.created.0.reward' => 'boolean',
    'result.created.0.rejected' => 'boolean',
    'result.created.0.notes' => 'null',
    'result.created.0.receiptId' => 'integer|null',
    'result.created.0.receiptHasItems' => 'boolean',
    'result.created.0.itemId' => 'array|null',
    'result.created.0.courierLogo' => 'string|null',
    'result.created.0.createdBy' => 'array|null',
    'result.created.0.createdByBuyer' => 'boolean',
    'result.created.0.orderNumber' => 'null',
    'result.created.0.orderAmount' => 'null',
    'result.created.0.shippingDate' => 'null',
    'result.created.0.receivedDate' => 'null',
    'result.created.0.createdAt' => 'integer',
    'result.created.0.updatedAt' => 'integer',
    'result.errors' => 'array',
];

return [
    'successBuyer' => [
        [
            'dataComment' => 'Success create tracking number',
            'request' => [
                'trackingNumber' => $trackingNumber1 = '604504820498'
            ],
            'response' => [
                ['trackingNumber' => $trackingNumber1]
            ],
            'responseType' => $responseType
        ],
    ],
    'successReceiver' => [
        [
            'dataComment' => 'Success create tracking number',
            'request' => [
                'trackingNumber' => $trackingNumber2 = '204504820490',
                "isReceipt" => true
            ],
            'response' => [
                ['trackingNumber' => $trackingNumber2],
                ['buyer' => null]
            ],
            'responseType' => $responseType
        ]
    ],
    'successAdmin' => [
//        [
//            'dataComment' => 'Success create tracking number',
//            'request' => [
//                'trackingNumber' => $trackingNumber3 = '123459876521',
//                'buyerId' => UsersTableSeeder::USER_BUYER
//            ],
//            'response' => [
//                ['trackingNumber' => $trackingNumber3]
//            ],
//            'responseType' => $responseType
//        ],
        [
            'dataComment' => 'Success create tracking number',
            'request' => [
                'trackingNumber' => $trackingNumber4 = '1234559876521',
                "isReceipt" => true
            ],
            'response' => [
                ['trackingNumber' => $trackingNumber4]
            ],
            'responseType' => $responseType
        ],
    ],
    'successManager' => [
        [
            'dataComment' => 'Success create tracking number',
            'request' => [
                'trackingNumber' => $trackingNumber5 = '98652598989',
                'buyerId' => UsersTableSeeder::USER_BUYER
            ],
            'response' => [
                ['trackingNumber' => $trackingNumber5]
            ],
            'responseType' => $responseType
        ],
    ],
    'validationBefore' => [
        [
            'dataComment' => 'Check create tracking number in receipt with empty fields',
            'request' => [
                "isReceipt" => true
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create tracking number in list TN with empty fields',
            'request' => [
                "isReceipt" => false
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create tracking number with incorrect data type and value',
            'request' => [
                'trackingNumber' => 12345,
                'buyerId' => "test"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'The tracking number must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long and buyer id validation',
            'request' => [
                'trackingNumber' => Str::random(100000),
                'buyerId' => 1234545
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number should contain at most 10000 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ]
    ],
    'validationAfter' => [
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                'trackingNumber' => "".$tn1.",".$tn2.""
            ],
            'response' => [
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number should contain at most 40 character(s).',
                    'value' => $tn1
                ],
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number should contain at most 40 character(s).',
                    'value' => $tn2,
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too short validation',
            'request' => [
                'trackingNumber' => "".$tn3.",".$tn4.""
            ],
            'response' => [
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number should contain at least 8 character(s).',
                    'value' => $tn3
                ],
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number should contain at least 8 character(s).',
                    'value' => $tn4,
                ]
            ]
        ],
        [
            'dataComment' => 'Check wrong tracking Number',
            'request' => [
                'trackingNumber' => '123!'
            ],
            'response' => [
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
                    'value' => '123!'
                ]
            ]
        ],
        [
            'dataComment' => 'Check wrong tracking Number',
            'request' => [
                'trackingNumber' => '123!'
            ],
            'response' => [
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
                    'value' => '123!'
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique validation',
            'request' => [
                'trackingNumber' => '204504820484',
                "isReceipt" => false
            ],
            'response' => [
                [
                    'field' => 'trackingNumber',
                    'message' => 'Tracking number has already been taken. Entered: 204504820484',
                    'value' => '204504820484'
                ]
            ]
        ]
    ]
];
