<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success item export',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.url' => 'string',
            ]
        ],
    ],
    'validationSku' => [
        [
            'dataComment' => 'Export with wrong data type in sku parameter',
            'request' => [
                'sku' => 12345
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'sku',
                        'message' => 'The sku must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ],
        ]
    ],
    'validationUpc' => [
        [
            'dataComment' => 'Export with wrong data type in upc parameter',
            'request' => [
                'upc' => 12345
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ]
                ]
            ],
        ]
    ],
    'validationStatus' => [
        [
            'dataComment' => 'Export with wrong data type in status parameter',
            'request' => [
                'status' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ]
                ]
            ],
        ]
    ],
];
