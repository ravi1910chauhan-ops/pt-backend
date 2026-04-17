<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Item\Item;
use App\Validators\ErrorList;

$item = Item::factory([
    'upc' => $upcItem = '123456789012',
    'title' => $titleItem = 'New title',
    'sku' => $scuItem = 'New-sku'
])->create();

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.sku' => 'string',
    'result.title' => 'string',
    'result.cost' => 'integer|float',
    'result.inventory' => 'integer',
    'result.totalCost' => 'integer|double|float',
    'result.canBeDeleted' => 'boolean',
    'result.doubleVerify' => 'boolean',
    'result.serialRequired' => 'boolean',
    'result.images' => 'array|null',
    'result.upc' => 'string',
    'result.upcLink' => 'string|null',
    'result.model' => 'string',
    'result.partNumber' => 'integer|null',
    'result.brand' => 'string',
    'result.asin' => 'string|null',
    'result.requiredSerialLength' => 'integer',
    'result.description' => 'string',
    'result.color' => 'string',
    'result.dimension' => 'string|null',
    'result.weight' => 'double|integer',
    'result.price' => 'float|integer',
    'result.calculatedCost' => 'float|integer',
    'result.commission' => 'float|integer',
    'result.boxQuantity' => 'float|integer',
    'result.boxWeight' => 'float|integer',
    'result.status' => 'integer',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
    'result.sync' => 'boolean',
];

return [
    'success' => [
        [
            'dataComment' => 'Success create receipt item',
            'request' => [
                'upc' => $upc = '190198764690',
                'sync' => $sync = true
            ],
            'response' => [
                ['upc' => $upc],
                ['sync' => $sync],
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create item with empty fields',
            'request' => [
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
            'dataComment' => 'Check create item with incorrect data type and value',
            'request' => [
                'upc' => 123,
                'sync' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be between 11 and 15 digits.',
                        'code' => ErrorList::DIGITS_BETWEEN
                    ],
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        "code" => ErrorList::BOOLEAN_INVALID,
                        "field" => "sync",
                        "message" => "Sync must be either \"true\" or \"false\""
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check item with upc, title, sku witch already exist',
            'request' => [
                'upc' => $upcItem,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'Upc has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
