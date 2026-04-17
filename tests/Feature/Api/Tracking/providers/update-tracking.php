<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\TrackingNumber\TrackingNumber;
use App\Validators\ErrorList;
use Database\Seeders\TrackingNumberTableSeeder;
use Illuminate\Support\Str;

TrackingNumber::factory(['tracking_number' => '204504820484'])->create();

return [
    'successAdmin' => [
        [
            'dataComment' => 'Success update tracking number',
            'request' => [
                'trackingNumber' => TrackingNumberTableSeeder::TRACKING_NUMBER_VALUE_6,
                'notes' => 'test'
            ],
            'response' => [
                ['trackingNumber' => TrackingNumberTableSeeder::TRACKING_NUMBER_VALUE_6],
                ['notes' => 'test']
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.trackingNumber' => 'string',
                'result.notes' => 'string|null',
            ]
        ]
    ],
    'successBuyer' => [
        [
            'dataComment' => 'Success update tracking number',
            'request' => [
                "orderNumber" => $number = 'test number',
                "orderAmount" => $amount = 526,
                'notes' => $notes = 'new notes'
            ],
            'response' => [
                ["orderNumber" => $number],
                ["orderAmount" => "526"],
                ['notes' => $notes]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.trackingNumber' => 'string',
                'result.notes' => 'string|null',
            ]
        ]
    ],
    'validationAdmin' => [
        [
            'dataComment' => 'Check update user with empty fields',
            'request' => [
                "trackingNumber" => ""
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
        /*[
            'dataComment' => 'Check incorrect data type and value',
            'request' => [
                'trackingNumber' => 55555,
                'notes' => 111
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
                        'message' => 'The tracking number was not found.',
                        'code' => ErrorList::TRACKING_NUMBER_NOT_FOUND
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],*/
        /*[
            'dataComment' => 'Check string too long and number too big validation',
            'request' => [
                'trackingNumber' => Str::random(10000),
                'notes' => Str::random(30000)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number should contain at most 40 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'trackingNumber',
                        'message' => 'The tracking number was not found.',
                        'code' => ErrorList::TRACKING_NUMBER_NOT_FOUND,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],*/
        /*[
            'dataComment' => 'Check wrong tracking Number',
            'request' => [
                'trackingNumber' => '123!'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
                        'code' => ErrorList::ALPHA_NUM,
                    ],
                    [
                        'field' => 'trackingNumber',
                        'message' => 'The tracking number was not found.',
                        'code' => ErrorList::TRACKING_NUMBER_NOT_FOUND,
                    ]
                ]
            ]
        ],*/
        /*[
            'dataComment' => 'Check unique validation',
            'request' => [
                'trackingNumber' => '204504820484'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ]
                ]
            ]
        ],*/
    ],
    'validationBuyer' => [
        [
            'dataComment' => 'Check update tracking with incorrect data type',
            'request' => [
                "orderNumber" => 123,
                "orderAmount" => "test",
                'notes' => 111
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'orderNumber',
                        'message' => 'The order number must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'orderAmount',
                        'message' => 'Order amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update tracking with too long data',
            'request' => [
                "orderNumber" => Str::random(60),
                "orderAmount" => 100000000,
                'notes' => Str::random(30000)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'orderNumber',
                        'message' => 'Order number should contain at most 55 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'orderAmount',
                        'message' => 'Order amount must be no greater than 1000000.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update tracking with too small data',
            'request' => [
                "orderAmount" => 0.001,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'orderAmount',
                        'message' => 'Order amount must be no less than 0.05.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ]
                ]
            ]
        ]
    ]
];
