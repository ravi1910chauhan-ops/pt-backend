<?php

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;

$title = 'test '.rand(1, 1000);

return [
    'success' => [
        [
            'dataComment' => 'Success ticket type change',
            'request' => [
                'title' => $title,
            ],
            'response' => [
                'title' => $title,
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.title' => 'string',
                'result.isUsed' => 'boolean',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check create type with empty fields',
            'request' => [
                "title" => "",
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
                "title" => "ACH",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'title',
                        'message' => 'Type ACH has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID
                    ]
                ]
            ]
        ]
    ]
];
