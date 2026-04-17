<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Str;

return [
    'success' => [
        [
            'dataComment' => 'Success create item',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.upc' => 'string',
                'result.title' => 'string',
                'result.description' => 'string',
                'result.brand' => 'string',
                'result.model' => 'string',
                'result.color' => 'string',
                'result.size' => 'string',
                'result.dimensions' => 'string|null',
                'result.weight' => 'double',
                'result.category' => 'string',
                'result.elid' => 'string',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create item with empty fields',
            'request' => [
                 'code' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'Upc cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create item with empty fields',
            'request' => [
                'code' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'Upc must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be between 11 and 15 digits.',
                        'code' => ErrorList::DIGITS_BETWEEN,
                    ]
                ]
            ]
        ],
    ]
];
