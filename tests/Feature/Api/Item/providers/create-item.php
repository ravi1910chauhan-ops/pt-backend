<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Item\Item;
use App\Validators\ErrorList;
use Illuminate\Support\Str;

$item = Item::factory([
    'upc' => $upcItem = '123456789012',
    'title' => $titleItem = 'New title',
    'sku' => $scuItem = 'New-sku'])->create();

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.sku' => 'string',
    'result.title' => 'string',
    'result.cost' => 'integer|double',
    'result.inventory' => 'integer',
    'result.totalCost' => 'integer|double|float',
    'result.canBeDeleted' => 'boolean',
    'result.doubleVerify' => 'boolean',
    'result.serialRequired' => 'boolean',
    'result.sellercloudSerialRequired' => 'boolean',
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
    'result.calculatedCost' => 'double|integer',
    'result.commission' => 'float|integer',
    'result.boxType' => 'null',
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
            'dataComment' => 'Success create item',
            'request' => [
                'upc' => $upc = '190198764690',
                'title' => $title = 'Test title',
                'sku' => $scu = 'Test-sku',
                'cost' => $cost = 25.55,
            ],
            'response' => [
                ['upc' => $upc],
                ['title' => $title],
                ['sku' => $scu],
                ['cost' => $cost],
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
                        'field' => 'title',
                        'message' => 'Title cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create item with incorrect data type and value',
            'request' => [
                'upc' => 123,
                'title' => 456,
                'sku' => 789,
                'cost' => 'test',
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
                        'field' => 'title',
                        'message' => 'The title must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'The sku must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'cost',
                        'message' => 'Cost must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                'upc' => Str::random(16),
                'title' => Str::random(300),
                'sku' => Str::random(50),
                'cost' => 1000000000
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be between 11 and 15 digits.',
                        'code' => ErrorList::DIGITS_BETWEEN,
                    ],
                    [
                        'field' => 'title',
                        'message' => 'Title should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku should contain at most 40 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'cost',
                        'message' => 'Cost must be no greater than 1000000.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check item with upc, title, sku witch already exist',
            'request' => [
                'upc' => $upcItem,
                'title' => $titleItem,
                'sku' => $scuItem
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'upc',
                        'message' => 'Upc has already been taken. Entered: '.$upcItem,
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
