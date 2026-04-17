<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Item\Item;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use App\Models\Warehouse\Warehouse;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Str;

$item = Item::where('id', ItemTableSeeder::ITEM_1)->first();
$warehouse = Warehouse::where('id', WarehouseTableSeeder::WAREHOUSE_1)->first();

return [
    'success' => [
        [
            'dataComment' => 'Success create inventory adjustment',
            'request' => [
                'warehouseId' => $warehouse->id,
                'sku' => $item->sku,
                'quantity' => $quantity = 10,
                'notes' => $notes = 'Lorem ipsum',
            ],
            'response' => [
                ['upc' => $item->upc],
                ['title' => $item->title],
                ['sku' => $item->sku],
                ['warehouseId' => $warehouse->warehouse_id],
                ['quantity' => $quantity],
                ['notes' => $notes]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.images' => 'array|null',
                'result.title' => 'string',
                'result.upc' => 'string',
                'result.sku' => 'string',
                'result.cost' => 'integer',
                'result.quantity' => 'integer',
                'result.totalCost' => 'integer',
                'result.notes' => 'string',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
                'result.warehouseId' => 'string',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create item with empty fields',
            'request' => [
                'warehouseId' => '',
                'sku' => '',
                'quantity' => '',
                'notes' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create item with incorrect data type and value',
            'request' => [
                'warehouseId' => 'test',
                'sku' => 123,
                'quantity' => 'test',
                'notes' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'The sku must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long and number too big validation',
            'request' => [
                'warehouseId' => $warehouse->id,
                'sku' => $item->sku,
                'quantity' => 2147483648,
                'notes' => Str::random(3000),

            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity must be no greater than 2147483647.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check number too small validation',
            'request' => [
                'warehouseId' => $warehouse->id,
                'sku' => $item->sku,
                'quantity' => -2147483649,
                'notes' => 'test',

            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity must be no less than -2147483648.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check exist validation',
            'request' => [
                'warehouseId' => 9999,
                'sku' => 'test',
                'quantity' => 10,
                'notes' => 'test',

            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ]
                ]
            ]
        ],
    ]
];
