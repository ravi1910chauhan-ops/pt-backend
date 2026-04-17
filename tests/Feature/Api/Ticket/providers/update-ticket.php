<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\UsersTableSeeder;
use App\Models\Ticket\Ticket;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success update payment fields',
            'request' => [
                'buyerId' => UsersTableSeeder::USER_BUYER_2,
                'priority' => Ticket::PRIORITY_MEDIUM,
                'employeeId' => UsersTableSeeder::DEFAULT_ADMIN,
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.buyer' => 'array',
                'result.employee' => 'array',
                'result.buyer.id' => 'integer',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'null|string',
                'result.buyer.lastName' => 'null|string',
                'result.buyer.email' => 'string',
                'result.buyer.wholesaler' => 'boolean',
                'result.types' => 'array',
                'result.title' => 'string',
                'result.description' => 'string',
                'result.priority' => 'integer',
                'result.status' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update ticket with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'Priority cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update ticket with incorrect data type',
            'request' => [
                'buyerId' => "test",
                'priority' => "test",
                'employeeId' => "test",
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
                        'field' => 'employeeId',
                        'message' => 'Employee id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'Priority must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'The selected priority is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update ticket with incorrect data type',
            'request' => [
                'buyerId' => 999,
                'priority' => 999,
                'employeeId' => 999,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'employeeId',
                        'message' => 'Employee id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'The selected priority is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
    ]
];
