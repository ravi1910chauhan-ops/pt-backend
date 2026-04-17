<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Validators\ErrorList;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.receiptId' => 'integer',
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

$trackingNumber = [
    'result.trackingNumbers.0' => 'array',
    'result.trackingNumbers.0.id' => 'integer',
    'result.trackingNumbers.0.trackingNumber' => 'string',
    'result.trackingNumbers.0.courierLogo' => 'string|null',
];


/** @var ReturnTaskItemSerial $serial4 */
$serial = ReturnTaskItemSerial::factory(
    [
        'serial' => 'test123',
    ]
)->create();

$serialLong = ReturnTaskItemSerial::factory(
    [
        'serial' => '1234567890123'
    ]
)->create();

/** @var TrackingNumber $tracking */
$tracking = TrackingNumber::factory()->create(
    [
        'buyer_id' => UsersTableSeeder::USER_BUYER,
        'created_by' => UsersTableSeeder::USER_BUYER,
        'created_by_buyer' => true,
        'received' => true,
        'receipt_id' => ReceivingTableSeeder::ITEM_5
    ]
);

$tracking2 = TrackingNumber::factory()->create(
    [
        'tracking_number' => "12345678",
        'buyer_id' => UsersTableSeeder::USER_BUYER,
        'created_by' => UsersTableSeeder::USER_BUYER,
        'created_by_buyer' => true,
        'receipt_id' => ReceivingTableSeeder::ITEM_1,
        'received' => true
    ]
);

$receipt = Receipt::factory()->create();

/** @var User $user */
$user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->first();

/** @var Item $itemActive */
$itemActive = Item::factory(['status' => 1, 'required_serial_length' => 10])->create();
/** @var Item $itemInactive */
$itemInactive = Item::factory(['status' => 2])->create();
/** @var Item $itemInactive */
$itemInactive2 = Item::factory(['status' => 2])->create();

ReturnTask::factory([
    'receipt_id' => ReceivingTableSeeder::ITEM_1,
])->create();

return [
    'success' => [
        [
            'dataComment' => 'Success create return task with damage type',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_5,
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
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
                ["trackingNumber" => $tracking->tracking_number],
                ["receiptId" => ReceivingTableSeeder::ITEM_5],
                ["quantity" => 10],
                ["itemsQuantity" => 10],
                ["type" => ReturnTaskItem::TYPE_WRONG],
                ["description" => "test"],
                ["serial" => $serial->serial]
            ],
            'responseType' => array_merge($responseType, $trackingNumber)
        ],
        [
            'dataComment' => 'Success create return task with inactive type',
            'request' => [
                "receiptId" => $receipt->id,
                "items" => [
                    [
                        "itemId" => $itemInactive2->id,
                        "quantity" => 7,
                        "type" => ReturnTaskItem::TYPE_INACTIVE,
                        "serials" => []
                    ]
                ],
            ],
            'response' => [
                ["receiptId" => $receipt->id],
                ["quantity" => 7],
                ["itemsQuantity" => 7],
                ["type" => ReturnTaskItem::TYPE_INACTIVE]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create return task with empty package type',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_4,
                "items" => [
                    [
                        "itemId" => null,
                        "type" => ReturnTaskItem::TYPE_EMPTY,
                    ]
                ],
            ],
            'response' => [
                ["receiptId" => ReceivingTableSeeder::ITEM_4],
                ["itemsQuantity" => 0],
                ["quantity" => 0],
                ["type" => ReturnTaskItem::TYPE_EMPTY],
                ["item" => null]
            ],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success create return task with wrong item type',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_3,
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
                ["receiptId" => ReceivingTableSeeder::ITEM_3],
                ["itemsQuantity" => 5],
                ["quantity" => 5],
                ["type" => ReturnTaskItem::TYPE_WRONG],
                ["item" => null],
                ["description" => "test"]
            ],
            'responseType' => $responseType,
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Create return task with empty data',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with wrong receipt id',
            'request' => [
                "receiptId" => 99999,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with already exist receipt id',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_1,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptId',
                        'message' => 'Receipt id has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with incorrect data',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_5,
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => -10,
                        "type" => 999,
                        "serials" => 123
                    ]
                ],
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
                        'field' => 'items.0.serials',
                        'message' => 'The Serials must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'Quantity must be no less than 1.',
                        'code' => ErrorList::NUMBER_TOO_SMALL,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with incorrect data',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_5,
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
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with empty description',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_5,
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
            'dataComment' => 'Create return task with active item and type inactive',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_3,
                "items" => [
                    [
                        "itemId" => $itemActive->id,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_INACTIVE,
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
                        'message' => 'The item is active.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with inactive item and type damage',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_3,
                "items" => [
                    [
                        "itemId" => $itemInactive->id,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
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
                        'message' => 'The item is inactive.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with inactive item and type buyer request',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_3,
                "items" => [
                    [
                        "itemId" => $itemInactive->id,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_BUYER_REQUEST,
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
                        'message' => 'The item is inactive.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Create return task with serial when serial length more the serial length in item',
            'request' => [
                "receiptId" => ReceivingTableSeeder::ITEM_3,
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
                "receiptId" => ReceivingTableSeeder::ITEM_5,
                "items" => [
                    [
                        "itemId" => ItemTableSeeder::ITEM_1,
                        "quantity" => 5,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [
                            $serial->id,
                        ],
                        "description" => "test",
                    ],
                    [
                        "itemId" => ItemTableSeeder::ITEM_2,
                        "quantity" => 10,
                        "type" => ReturnTaskItem::TYPE_DAMAGE,
                        "serials" => [
                            $serial->id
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
