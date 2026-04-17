<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Image\Image;
use App\Models\Item\Item;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Validators\ErrorList;
use Database\Seeders\ItemTableSeeder;
use Illuminate\Support\Str;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.receiptId' => 'integer',
    'result.trackingNumbers' => 'array',
    'result.ticketId' => 'integer|null',
    'result.warehouse' => 'array',
    'result.warehouse.id' => 'integer',
    'result.warehouse.warehouseId' => 'string',
    'result.status' => 'integer',
    'result.notes' => 'string|null',
    'result.createdBy' => 'array',
    'result.createdBy.id' => 'integer',
    'result.createdBy.uid' => 'integer',
    'result.createdBy.firstName' => 'string',
    'result.createdBy.lastName' => 'string',
    'result.createdBy.email' => 'string',
    'result.items' => 'array',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];


/** @var ReturnTaskItemSerial $serial4 */
$serial = ReturnTaskItemSerial::factory(
    [
        'serial' => 'test123',
    ]
)->create();

$serial2 = ReturnTaskItemSerial::factory(
    [
        'serial' => 'test1234',
    ]
)->create();

$serialLong = ReturnTaskItemSerial::factory(
    [
        'serial' => '1234567890123'
    ]
)->create();

/** @var RmaTrackingNumber $rma */
$rma = RmaTrackingNumber::factory()->create();
$rma2 = RmaTrackingNumber::factory()->create();

/** @var RmaTrackingNumber $rma2 */
$rma2 = RmaTrackingNumber::factory()->create();

/** @var Item $itemActive */
$itemActive = Item::factory(['status' => 1, 'required_serial_length' => 10])->create();
/** @var Item $itemInactive */
$itemInactive = Item::factory(['status' => 2])->create();

$returnTask = ReturnTask::factory()->create();
$returnItem = ReturnTaskItem::factory()->create(
    [
        'return_task_id' => $returnTask->id,
        'item_id' => ItemTableSeeder::ITEM_1,
        'type' => ReturnTaskItem::TYPE_WRONG,
        'quantity' => 5
    ]
);
$returnItem2 = ReturnTaskItem::factory()->create(
    [
        'return_task_id' => $returnTask->id,
        'item_id' => ItemTableSeeder::ITEM_2,
        'type' => ReturnTaskItem::TYPE_DAMAGE,
        'quantity' => 7
    ]
);

$image = Image::factory()->create();
Image::factory(['parent_id' => $image->id])->create();

return [
    'success' => [
        [
            'dataComment' => 'Success update return task',
            'request' => [
                "items" => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [],
                        "images" => [$image->id],
                        "description" => "string"
                    ]
                ]
            ],
            'response' => [
                ["quantity" => 10],
                ["type" => ReturnTaskItem::TYPE_DAMAGE],
                ["description" => "string"]
            ],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success update return task with inactive type',
            'request' => [
                "items" => [
                    [
                        "itemId" => $itemInactive->id,
                        "quantity" => 2,
                        "type" => ReturnTaskItem::TYPE_INACTIVE,
                        "serials" => []
                    ]
                ],
            ],
            'response' => [
                ["quantity" => 2],
                ["itemsQuantity" => 2],
                ["type" => ReturnTaskItem::TYPE_INACTIVE]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success update return task with wrong item type',
            'request' => [
                "items" => [
                    [
                        "itemId" => null,
                        "type" => ReturnTaskItem::TYPE_WRONG,
                        "quantity" => 5,
                        "description" => "test"
                    ]
                ],
            ],
            'response' => [
                ["itemsQuantity" => 7],
                ["quantity" => 5],
                ["type" => ReturnTaskItem::TYPE_WRONG],
                ["item" => null],
                ["description" => "test"]
            ],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success update return task with empty package type',
            'request' => [
                "items" => [
                    [
                        "itemId" => null,
                        "type" => ReturnTaskItem::TYPE_EMPTY,
                    ]
                ],
            ],
            'response' => [
                ["itemsQuantity" => 7],
                ["quantity" => 0],
                ["type" => ReturnTaskItem::TYPE_EMPTY],
                ["item" => null]
            ],
            'responseType' => $responseType,
        ]
    ],
    'successRma' => [
        [
            'dataComment' => 'Success update return task',
            'returnTask' => $returnTask->id,
            'request' => [
                "items" => [
                    [
                        'itemId' => ItemTableSeeder::ITEM_1,
                        'type' => ReturnTaskItem::TYPE_WRONG,
                        'quantity' => 5,
                        "description" => "test"
                    ],
                    [
                        'itemId' => ItemTableSeeder::ITEM_2,
                        'type' => ReturnTaskItem::TYPE_DAMAGE,
                        'quantity' => 7,
                        "description" => "test"
                    ]
                ],
                "rmaTrackingNumbers" => [
                    [
                        "rmaTrackingId" => $rma->id,
                        "items" => [
                            [
                                "returnItemId" => $returnItem->id,
                                "serial" => $serial->id,
                                "quantity" => 1
                            ]
                        ]
                    ],
                    [
                        "rmaTrackingId" => $rma2->id,
                        "items" => [
                            [
                                "returnItemId" => $returnItem2->id,
                                "serial" => null,
                                "quantity" => 1
                            ]
                        ]
                    ]
                ]
            ],
            'responseType' => $responseType,
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Update return task with empty type',
            'request' => [
                'items' => "test",
                "rmaTrackingNumbers" => "test"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items',
                        'message' => 'The items must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers',
                        'message' => 'The rma tracking numbers must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task without itemId',
            'request' => [
                'items' => [
                    [
                        "quantity" => 10,
                        "type" => 1,
                        "description" => "test"
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'The items.0.itemId field is required when items.0.type is 1.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with empty type',
            'request' => [
                'items' => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => "",
                        "type" => "",
                        "serials" => [],
                        "description" => ""
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.type',
                        'message' => 'Items.0.type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with empty quantity and description',
            'request' => [
                'items' => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => "",
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [],
                        "description" => ""
                    ]
                ],
                "rmaTrackingNumbers" => [
                    [
                        "rmaTrackingId" => "",
                        "items" => [
                            [
                                "returnItemId" => "",
                                "quantity" => ""
                            ]
                        ]
                    ],
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items',
                        'message' => 'Quantity must be no less than 1.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ],
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'The Quantity field is required when items.0.type is 1.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ],
                    [
                        'field' => 'items.0.description',
                        'message' => 'The items.0.description field is required when items.0.type is 1.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.rmaTrackingId',
                        'message' => 'RmaTrackingNumbers.0.rmaTrackingId cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.returnItemId',
                        'message' => 'RmaTrackingNumbers.0.items.0.returnItemId cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.quantity',
                        'message' => 'RmaTrackingNumbers.0.items.0.quantity cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with incorrect type',
            'request' => [
                'items' => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => 1,
                        "type" => 999
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.type',
                        'message' => 'The selected items.0.type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with incorrect data and q-ty too less',
            'request' => [
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => -10,
                        "type" => 999
                    ],
                ],
                "rmaTrackingNumbers" => [
                    [
                        "rmaTrackingId" => 123,
                        "items" => [
                            [
                                "returnItemId" => 123,
                                "serial" => 123,
                                "quantity" => -10
                            ]
                        ]
                    ],
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.type',
                        'message' => 'The selected items.0.type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'Quantity must be no less than 1.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.rmaTrackingId',
                        'message' => 'RmaTrackingNumbers.0.rmaTrackingId is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.returnItemId',
                        'message' => 'RmaTrackingNumbers.0.items.0.returnItemId is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.serial',
                        'message' => 'RmaTrackingNumbers.0.items.0.serial is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.quantity',
                        'message' => 'RmaTrackingNumbers.0.items.0.quantity must be no less than 1.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with incorrect data type',
            'request' => [
                "items" => [
                    [
                        "itemId" => "test",
                        "quantity" => "test",
                        "type" => "test",
                        "serials" => 21
                    ]
                ],
                "rmaTrackingNumbers" => [
                    [
                        "rmaTrackingId" => "test",
                        "items" => [
                            [
                                "returnItemId" => "test",
                                "serial" => "test",
                                "quantity" => "test"
                            ]
                        ]
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Items.0.itemId must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'items.0.type',
                        'message' => 'Items.0.type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'items.0.type',
                        'message' => 'The selected items.0.type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'items.0.serials',
                        'message' => 'The Serials must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ],
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'Quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.rmaTrackingId',
                        'message' => 'RmaTrackingNumbers.0.rmaTrackingId must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.returnItemId',
                        'message' => 'RmaTrackingNumbers.0.items.0.returnItemId must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.serial',
                        'message' => 'RmaTrackingNumbers.0.items.0.serial must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.quantity',
                        'message' => 'RmaTrackingNumbers.0.items.0.quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with incorrect data',
            'request' => [
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => 9999999,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [
                            $serial->id,
                        ],
                        "description" => Str::random(3000)
                    ]
                ],
                "rmaTrackingNumbers" => [
                    [
                        "rmaTrackingId" => $rma->id,
                        "items" => [
                            [
                                "returnItemId" => $returnItem->id,
                                "serial" => null,
                                "quantity" => 9999999
                            ]
                        ]
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'Quantity must be no greater than 100000.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'items.0.description',
                        'message' => 'Items.0.description should contain at most 255 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'rmaTrackingNumbers.0.items.0.quantity',
                        'message' => 'RmaTrackingNumbers.0.items.0.quantity must be no greater than 100000.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Update return task with empty description',
            'request' => [
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [
                            $serial->id,
                        ],
                        "description" => ''
                    ]
                ],
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.description',
                        'message' => 'The items.0.description field is required when items.0.type is 1.',
                        'code' => ErrorList::REQUIRED_WHEN_IS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with serial when serial length more the serial length in item',
            'request' => [
                "items" => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [
                            $serialLong->id,
                        ],
                        "description" => 'test'
                    ]
                ],
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items',
                        'message' => 'The serial number must have 10 characters.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with the same serial in two items',
            'request' => [
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_WRONG,
                        "serials" => [
                            $serial->id,
                        ],
                        "description" => "test",
                    ],
                    [
                        "itemId" => ItemTableSeeder::ITEM_2,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_WRONG,
                        "serials" => [
                            $serial->id,
                        ],
                        "description" => "test",
                    ]
                ],
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items',
                        'message' => 'Serial has already been taken.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ]
    ]
];
