<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;

return [
    'success' => [
        [
            'dataComment' => 'Success create ticket type',
            'request' => [
                "title" => 'new type',
            ],
            'response' => [
                ['title' => 'new type'],
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.title' => 'string',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check create type with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Title cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type with incorrect data type',
            'request' => [
                "title" => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'The title must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type too short data',
            'request' => [
                "title" => Str::random(1),
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Title should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type too long data',
            'request' => [
                "title" => Str::random(300),
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Title should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Unique validation',
            'request' => [
                "title" => 'test12345678',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Type test12345678 has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID
                    ]
                ]
            ]
        ]
    ]
];
