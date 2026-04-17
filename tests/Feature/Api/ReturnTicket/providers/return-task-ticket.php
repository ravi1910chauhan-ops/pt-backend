<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\File\File;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketType;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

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

$returnTicketTypes = TicketType::query()->whereIn('title', [
    'Item Damage',
    'Item Missing',
    'Wrong Item Received',
    'Item Not Active',
    'Buyer Request',
])->pluck('id')->toArray();

$file = File::factory()->create();

return [
    'successAdmin' => [
        [
            'dataComment' => 'Success create ticket from return task',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [$returnTicketTypes[0]],
                "title" => $title = 'test title',
                "description" => $description = 'test description',
                "fileIds" => [$file->id]
            ],
            'response' => [
                ['title' => $title],
                ['description' => $description],
                ['priority' => Ticket::PRIORITY_LOW],
            ],
            'responseType' => array_merge($response, [
                'result.employee.id' => 'integer',
                'result.employee.uid' => 'integer',
                'result.employee.firstName' => 'string',
                'result.employee.lastName' => 'string',
            ])
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Create ticket with empty data',
            'request' => [
                "buyerId" => "",
                "typeIds" => [],
                "title" => "",
                "description" => "",
                "fileIds" => ""
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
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
                        'field' => 'fileIds',
                        'message' => 'The file ids field must have a value.',
                        'code' => 0,
                    ],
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
                "fileIds" => 123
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
                        'field' => 'description',
                        'message' => 'The description must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'title',
                        'message' => 'The title must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'typeIds',
                        'message' => 'The selected type ids is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'fileIds',
                        'message' => 'The file ids must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
                    ],
                    [
                        'field' => 'typeIds',
                        'message' => 'The type ids must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "typeIds" => [$returnTicketTypes[0]],
                "title" => Str::random(300),
                "description" => Str::random(3000)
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
                "typeIds" => [$returnTicketTypes[0]],
                "title" => Str::random(1),
                "description" => Str::random(1)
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
                "fileIds" => [999]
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
                        'message' => 'The selected type ids is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'fileIds',
                        'message' => 'File ids is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ]
    ]
];
