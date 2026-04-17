<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Profile\UserProfile;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

$responseType = [
        'code' => 'integer',
        'status' => 'string',
        'message' => 'string',
        'result.id' => 'integer',
        'result.buyer' => 'array',
        'result.buyer.id' => 'integer',
        'result.buyer.uid' => 'integer',
        'result.buyer.firstName' => 'string',
        'result.buyer.lastName' => 'string',
        'result.buyer.email' => 'string',
        'result.buyer.wholesaler' => 'boolean',
        'result.type' => 'integer',
        'result.amount' => 'double|integer|null',
        'result.notes' => 'string|null',
        'result.createdBy' => 'array',
        'result.createdBy.uid' => 'integer',
        'result.createdBy.firstName' => 'string',
        'result.createdBy.lastName' => 'string',
        'result.createdBy.email' => 'string',
        'result.createdAt' => 'integer',
        'result.updatedAt' => 'integer',
    ];

UserProfile::query()->where('user_id', UsersTableSeeder::USER_BUYER)->update(['wholesaler' => true]);

$amount = 60;
$buyerId = UsersTableSeeder::USER_BUYER;
$notes = 'Lorem ipsum';

return [
    'success' => [
        [
            'dataComment' => 'Success update credit charge',
            'request' => [
                'type' => CreditCharge::TYPE_CHARGE,
                'amount' => $amount,
                'buyerId' => $buyerId,
                'notes' => $notes
            ],
            'response' => [
                ['type' => CreditCharge::TYPE_CHARGE],
                ['amount' => $amount],
                ['id' => $buyerId],
                ['notes' => $notes]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success update credit charge',
            'request' => [
                'type' => CreditCharge::TYPE_CREDIT,
                'amount' => $amount,
                'buyerId' => $buyerId,
                'notes' => $notes
            ],
            'response' => [
                ['type' => CreditCharge::TYPE_CREDIT],
                ['amount' => $amount],
                ['id' => $buyerId],
                ['notes' => $notes]
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Update credit charge with empty fields',
            'request' => [
                'type' => '',
                'amount' => '',
                'buyerId' => '',
                'notes' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'amount',
                        'message' => 'Amount cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Update credit charge with incorrect data type and value',
            'request' => [
                'type' => 'test',
                'amount' => 'test',
                'buyerId' => 'test',
                'notes' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'The selected type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Check exist validation',
            'request' => [
                'type' => 999999,
                'amount' => $amount,
                'buyerId' => 999999,
                'notes' => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'The selected type is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Check amount and notes too long validation',
            'request' => [
                'type' => CreditCharge::TYPE_CREDIT,
                'amount' => 1000001,
                'buyerId' => $buyerId,
                'notes' => Str::random(256)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no greater than 1000000.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Check string too short and number too short validation',
            'request' => [
                'type' => CreditCharge::TYPE_CREDIT,
                'amount' => 0.001,
                'buyerId' => $buyerId,
                'notes' => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'amount',
                        'message' => 'Amount must be no less than 0.01.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ]
                ]
            ],
        ],
    ],
    'validationId' => [
        [
            'dataComment' => 'Check empty id ',
            'id'=> ' ',
            'request' => []
        ],
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 'test',
            'request' => []
        ],
        [
            'dataComment' => 'Check exist id ',
            'id'=> 9999999,
            'request' => []
        ],
    ]
];
