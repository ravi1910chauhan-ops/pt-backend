<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;

return [
    'validation' => [
        [
            'dataComment' => 'Check create type with empty fields',
            'request' => [],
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
                        'field' => 'length',
                        'message' => 'Length cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'width',
                        'message' => 'Width cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'height',
                        'message' => 'Height cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type with incorrect data type',
            'request' => [
                "name" => 123,
                "length" => "ddd",
                "width" => "ddd",
                "height" => "ddd"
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
                        'field' => 'length',
                        'message' => 'Length must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'width',
                        'message' => 'Width must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'height',
                        'message' => 'Height must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type too short name',
            'request' => [
                "name" => Str::random(1),
            ],
            'response' => [
                [
                    'field' => 'name',
                    'message' => 'Name should contain at least 2 character(s).',
                    'code' => ErrorList::STRING_TOO_SHORT
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type too long name',
            'request' => [
                "name" => Str::random(300),
            ],
            'response' => [
                [
                    'field' => 'name',
                    'message' => 'Name should contain at most 255 character(s).',
                    'code' => ErrorList::STRING_TOO_LONG
                ]
            ]
        ],
        [
            'dataComment' => 'Check name Unique validation',
            'request' => [
                "name" => 'test12345678',
            ],
            'response' => [
                [
                    'field' => 'name',
                    'message' => 'Name has already been taken.',
                    'code' => ErrorList::UNIQUE_INVALID
                ]
            ]
        ],
        [
            'dataComment' => 'Check max values for length width and height',
            'request' => [
                "name" => 'hello',
                "length" => 400.10,
                "width" => 400.10,
                "height" => 400.10,
            ],
            'response' => [
                [
                    [
                        'field' => 'length',
                        'message' => 'Length must be no greater than 400.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                    [
                        'field' => 'width',
                        'message' => 'Width must be no greater than 400.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                    [
                        'field' => 'height',
                        'message' => 'Height must be no greater than 400.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check max values for length width and height',
            'request' => [
                "name" => 'hello',
                "length" => 0,
                "width" => 0,
                "height" => 0,
            ],
            'response' => [
                [
                    [
                        'field' => 'length',
                        'message' => 'Length must be no less than 0.01.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ],
                    [
                        'field' => 'width',
                        'message' => 'Width must be no less than 0.01.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ],
                    [
                        'field' => 'height',
                        'message' => 'Height must be no less than 0.01.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ],
                ]
            ]
        ]
    ]
];
