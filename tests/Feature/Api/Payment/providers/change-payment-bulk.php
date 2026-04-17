<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Payment\Payment;
use App\Validators\ErrorList;

$user = User::factory()->create(['role_id' => User::ROLE_BUYER]);
// create credit to add some money to balance
$credit = CreditCharge::factory()->create([
    'buyer_id' => $user->id,
    'amount' => 1000,
    'type' => CreditCharge::TYPE_CREDIT
]);

$requested = Payment::factory()->create(['status' => 1, 'amount' => 30, 'user_id' => $user->id]);
$requested2 = Payment::factory()->create(['status' => 1, 'amount' => 30, 'user_id' => $user->id]);
$sent = Payment::factory()->create(['status' => 3, 'amount' => 30, 'user_id' => $user->id]);
$hold = Payment::factory()->create(['status' => 4, 'amount' => 30, 'user_id' => $user->id]);
$void = Payment::factory()->create(['status' => 5, 'amount' => 30, 'user_id' => $user->id]);

return [
    'success' => [
        [
            'dataComment' => 'Success bulk update',
            'request' => [
                'ids' => [$requested->id, $requested2->id],
                'status' => Payment::STATUS_PROCESSING,
            ],
            'response' => [
            ],
            'responseType' => [
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check edit payment with requested status to sent',
            'request' => [
                'ids' => [$requested->id],
                'status' => Payment::STATUS_SENT,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with hold status to requested status',
            'request' => [
                'ids' => [$hold->id],
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to requested status',
            'request' => [
                'ids' => [$void->id],
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to processing status',
            'request' => [
                'ids' => [$void->id],
                'status' => Payment::STATUS_PROCESSING,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to hold status',
            'request' => [
                'ids' => [$void->id],
                'status' => Payment::STATUS_HOLD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with void status to sent status',
            'request' => [
                'ids' => [$void->id],
                'status' => Payment::STATUS_SENT,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to requested status',
            'request' => [
                'ids' => [$sent->id],
                'status' => Payment::STATUS_REQUESTED,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to processing status',
            'request' => [
                'ids' => [$sent->id],
                'status' => Payment::STATUS_PROCESSING,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check edit payment with sent status to hold status',
            'request' => [
                'ids' => [$sent->id],
                'status' => Payment::STATUS_HOLD,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'ids',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::CANT_CHANGE_VOID_PAYMENT_STATUS,
                    ]
                ]
            ]
        ]
    ]
];
