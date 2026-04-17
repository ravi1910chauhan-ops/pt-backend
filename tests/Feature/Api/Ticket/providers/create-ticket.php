<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\UsersTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;
use App\Models\Ticket\Ticket;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use Database\Seeders\FileTableSeeder;

$response = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.buyer' => 'array',
    'result.buyer.id' => 'integer',
    'result.buyer.uid' => 'integer',
    'result.buyer.firstName' => 'null|string',
    'result.buyer.lastName' => 'null|string',
    'result.buyer.email' => 'string',
    'result.buyer.wholesaler' => 'boolean',
    'result.employee' => 'array',
    'result.types' => 'array',
    'result.title' => 'string',
    'result.description' => 'string',
    'result.priority' => 'integer',
    'result.status' => 'integer',
    'result.createdByAdmin' => 'boolean',
    'result.createdBy' => 'array',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

return [
    'successAdmin' => [
        [
            'dataComment' => 'Success create ticket with files',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [TicketTypeTableSeeder::TYPE_1],
                "title" => $title = 'test title',
                "description" => $description = 'test description',
                "priority" => $priority = Ticket::PRIORITY_LOW,
                "fileIds" => [
                    FileTableSeeder::FILE_1, FileTableSeeder::FILE_2
                ]
            ],
            'response' => [
                ['title' => $title],
                ['description' => $description],
                ['priority' => $priority],
            ],
            'responseType' => array_merge($response, [
                'result.employee.id' => 'integer',
                'result.employee.uid' => 'integer',
                'result.employee.firstName' => 'string',
                'result.employee.lastName' => 'string',
            ])
        ],
        [
            'dataComment' => 'Success create ticket without files',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [TicketTypeTableSeeder::TYPE_1],
                "title" => 'test123456',
                "description" => 'test123456',
                "priority" => Ticket::PRIORITY_LOW,
            ],
            'response' => [
                ['title' => 'test123456'],
            ],
            'responseType' => $response
        ]
    ],
    'successBuyer' => [
        [
            'dataComment' => 'Success create ticket as a buyer',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [TicketTypeTableSeeder::TYPE_1],
                "title" => $title2 = 'test title 2',
                "description" => $description2 = 'test description 2',
                "priority" => $priority2 = Ticket::PRIORITY_CRITICAL
            ],
            'response' => [
                ['title' => $title2],
                ['description' => $description2],
                ['priority' => $priority2],
            ],
            'responseType' => array_merge($response, [
                'result.employee.id' => 'null',
                'result.employee.uid' => 'null',
                'result.employee.firstName' => 'null',
                'result.employee.lastName' => 'null',
            ])
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create ticket with empty fields',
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
                        'field' => 'typeIds',
                        'message' => 'Type ids cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'title',
                        'message' => 'Title cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'description',
                        'message' => 'Description cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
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
            'dataComment' => 'Check create ticket with incorrect data type and value',
            'request' => [
                "buyerId" => "test",
                "typeIds" => "test",
                "title" => 123,
                "description" => 123,
                "priority" => "test",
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
                        'field' => 'typeIds',
                        'message' => 'The type ids must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
                    ],
                    [
                        'field' => 'title',
                        'message' => 'The title must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'description',
                        'message' => 'The description must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'Priority must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'The selected priority is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [TicketTypeTableSeeder::TYPE_1],
                "title" => Str::random(300),
                "description" => Str::random(3000),
                "priority" => Ticket::PRIORITY_LOW
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Title should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'description',
                        'message' => 'Description should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too short validation',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [TicketTypeTableSeeder::TYPE_1],
                "title" => Str::random(1),
                "description" => Str::random(1),
                "priority" => Ticket::PRIORITY_LOW
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Title should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT,
                    ],
                    [
                        'field' => 'description',
                        'message' => 'Description should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check incorrect data validation',
            'request' => [
                "buyerId" => 999,
                "typeIds" => [999],
                "title" => Str::random(10),
                "description" => Str::random(100),
                "priority" => 999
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
                        'field' => 'typeIds',
                        'message' => 'Type ids is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'priority',
                        'message' => 'The selected priority is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ]
    ]
];
