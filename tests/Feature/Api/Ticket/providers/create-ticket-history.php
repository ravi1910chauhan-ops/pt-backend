<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\File\File;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.message' => 'string|null',
    'result.createdBy' => 'array',
    'result.createdBy.id' => 'integer',
    'result.createdBy.uid' => 'integer',
    'result.createdBy.firstName' => 'string|null',
    'result.createdBy.lastName' => 'string|null',
    'result.createdBy.roleId' => 'integer',
    'result.files' => 'array',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];
$files = [
    'result.files.0.id' => 'integer',
    'result.files.0.url' => 'string',
    'result.files.0.urlModified' => 'string|null',
    'result.files.0.filename' => 'string',
    'result.files.0.filesize' => 'integer',
    'result.files.0.filesizeModified' => 'integer'
];

$file = File::factory()->create();
$files10 = array_fill(0, 12, $file->id);

return [
    'success' => [
        [
            'dataComment' => 'Success create ticket massage (only text)',
            'request' => [
                'message' => 'Test message',
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create ticket massage (only file)',
            'request' => [
                "fileIds" => [$file->id]
            ],
            'responseType' => array_merge($responseType, $files)
        ],
        [
            'dataComment' => 'Success create ticket massage (text and file)',
            'request' => [
                'message' => 'Test message',
                "fileIds" => [$file->id]
            ],
            'responseType' => array_merge($responseType, $files)
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create message with empty fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'The message field is required when file ids is not present.',
                        'code' => ErrorList::REQUIRED_WHEN_NOT_PRESENT
                    ],
                    [
                        'field' => 'fileIds',
                        'message' => 'The file ids field is required when message is not present.',
                        'code' => ErrorList::REQUIRED_WHEN_NOT_PRESENT
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create message with incorrect data type',
            'request' => [
                'message' => 123,
                "fileIds" => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'message',
                        'message' => 'The message must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'fileIds',
                        'message' => 'The file ids must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create message with incorrect file',
            'request' => [
                "fileIds" => ['test']
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'fileIds',
                        'message' => 'File ids is invalid.',
                        'code' => ErrorList::EXIST_INVALID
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
        ],
        [
            'dataComment' => 'Check create message with too many files',
            'request' => [
                "fileIds" => $files10
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'fileIds',
                        'message' => 'The file ids may not have more than 10 items.',
                        'code' => 0
                    ]
                ]
            ]
        ],
    ]
];
