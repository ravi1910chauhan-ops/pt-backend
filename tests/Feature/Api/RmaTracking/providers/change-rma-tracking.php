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
                'notes' => 'test' ,
            ],
            'response' => [
                ['notes' => 'test'],
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.trackingNumber' => 'string',
                'result.notes' => 'string|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check change rma with incorrect data type',
            'request' => [
                'notes' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Edit create payment with string too long data in the fields',
            'request' => [
                'notes' => Str::random(300),
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
    ]
];
