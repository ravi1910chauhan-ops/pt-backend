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
            'dataComment' => 'Success update ticket history',
            'request' => [
                'message' => 'Test message 2',
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.message' => 'string',
                'result.createdBy' => 'array',
                'result.createdBy.id' => 'integer',
                'result.createdBy.uid' => 'integer',
                'result.createdBy.firstName' => 'string|null',
                'result.createdBy.lastName' => 'string|null',
                'result.createdBy.roleId' => 'integer',
                'result.files' => 'array',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ],
            'response' => [
                ['message' => 'Test message 2']
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update message with empty fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'Message cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update message with incorrect data type',
            'request' => [
                'message' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'The message must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create message with too short text',
            'request' => [
                "message" => '1'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'Message should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create message with too long text',
            'request' => [
                "message" => Str::random(3000)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'Message should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ]
                ]
            ]
        ]
    ],
    'validationMessage' => [
        [
            'dataComment' => 'Check update message witch was created ',
            'request' => [
                'message' => 'test'
            ],
            'response' => [
                'code' => 403
            ]
        ],
    ]
];
