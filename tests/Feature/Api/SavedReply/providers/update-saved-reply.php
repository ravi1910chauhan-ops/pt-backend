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
            'dataComment' => 'Success saved reply update',
            'request' => [
                'name' => 'Test2',
                'message' => 'Test2 message',
            ],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.name' => 'string',
                'result.message' => 'string',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check create reply with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'name',
                        'message' => 'Name cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'message',
                        'message' => 'Message cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create reply with incorrect data type',
            'request' => [
                'name' => 123,
                'message' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'name',
                        'message' => 'The name must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'message',
                        'message' => 'The message must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create reply with string too long',
            'request' => [
                'name' => Str::random(60),
                'message' => Str::random(2000),
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'name',
                        'message' => 'Name should contain at most 55 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                    [
                        'field' => 'message',
                        'message' => 'Message should contain at most 1000 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create reply with string too short',
            'request' => [
                'name' => 'test',
                'message' => '1',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'Message should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT,
                    ]
                ]
            ]
        ]
    ]
];
