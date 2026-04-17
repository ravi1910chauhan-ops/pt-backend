<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\Ticket\Ticket;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

$ticket = Ticket::factory(['id' => 111])->create();
$receipt = Receipt::factory(['id' => 333])->create();
$returnTask = ReturnTask::factory()->create([
    'receipt_id' => $receipt->id,
    'ticket_id' => $ticket->id
]);
$rma = RmaTrackingNumber::factory([
    'tracking_number' => "12345678",
    'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
    'return_task_id' => $returnTask->id,
    ])->create();

return [
    'success' => [
        [
            'dataComment' => 'Success rma create',
            'request' => [
                'trackingNumber' => 'testtn123',
            ],
            'response' => [],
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
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check create tracking number with empty fields',
            'request' => [],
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
            'dataComment' => 'Check create tracking number with incorrect data',
            'request' => [
                'trackingNumber' => 123,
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
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number should contain at least 8 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create tracking number with too long data',
            'request' => [
                'trackingNumber' => Str::random(100000),
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number should contain at most 40 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create tracking number with not allowed symbols',
            'request' => [
                'trackingNumber' => "12345678!",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
                        'code' => ErrorList::ALPHA_NUM
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create tracking number with empty fields',
            'request' => [
                'trackingNumber' => "12345678",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'The tracking number has already been received.',
                        'code' => ErrorList::RMA_TN_RECEIVED
                    ]
                ]
            ]
        ]
    ]
];
