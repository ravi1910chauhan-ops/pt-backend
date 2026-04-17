<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Invoice;
use App\Models\Serial\SerialHistory;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Str;
use App\Models\Serial\Serial;

$anyNumber = 'integer|float|null';
$anyInteger = 'integer|null';
$anyString = 'string|null';

/** @var Warehouse $warehouse */
$warehouse = Warehouse::factory(
    [
        'warehouse_id' => 'Test',
        'status' => Warehouse::STATUS_ENABLED
    ]
)->create();

/** @var Item $item */
$item = Item::factory(
    [
        'upc' => $upcItem = '123456789012',
        'title' => $titleItem = 'New title',
        'sku' => $scuItem = 'New-sku',
    ]
)->create();


$receipt = Receipt::factory()->create();
$invoice = Invoice\Invoice::factory()->create();

/** @var Serial $serial */
$serial = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => false,
        'created_by' => UsersTableSeeder::DEFAULT_ADMIN
    ]
)->create();

SerialHistory::factory()->create(
    [
        'serial_id' => $serial->id,
        'receipt_id' => null,
        'invoice_id' => null
    ]);


/** @var Serial $serial2 */
$serial2 = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => true
    ]
)->create();
SerialHistory::factory()->create(
    [
        'serial_id' => $serial2->id,
        'receipt_id' => $receipt->id,
        'invoice_id' => null
    ]);

/** @var Serial $serial3 */
$serial3 = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => true
    ]
)->create();
SerialHistory::factory()->create(
    [
        'serial_id' => $serial3->id,
        'receipt_id' => null,
        'invoice_id' => $invoice->id
    ]);

/** @var Serial $serial4 */
$serial4 = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => false
    ]
)->create();

/** @var TrackingNumber $tracking */
$tracking = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER, 'created_by_buyer' => true]);
$tracking2 = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER, 'created_by_buyer' => true]);

/** @var User $user */
$user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->first();
$user2 = User::query()->where('id', UsersTableSeeder::USER_BUYER_2)->first();
$warehouseId = $warehouse->id;
$deliveryMethod = Receipt::DELIVERY_SHIP_DIRECT;
$notes = "test";
$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.receiptType' => 'integer',
    'result.status' => 'integer',
    'result.total' => 'integer',
    'result.itemsCount' => 'integer|number',
    'result.itemsReceivedQuantity' => 'integer|number',
    'result.warehouse' => 'array',
    'result.warehouse.id' => 'integer',
    'result.warehouse.warehouseId' => 'string',
    'result.deliveryMethod' => 'integer',
    'result.trackingNumbers' => 'array',
    'result.items' => 'array',
    'result.items.0.id' => 'integer',
    'result.items.0.receiptId' => 'integer',
    'result.items.0.itemId' => 'integer',
    'result.items.0.receivedQuantity' => 'integer',
    'result.items.0.cost' => 'integer',
    'result.items.0.commission' => 'integer',
    'result.items.0.createdAt' => 'integer',
    'result.items.0.updatedAt' => 'integer',
    'result.items.0.serials' => 'array',
    'result.buyer' => 'array',
    'result.buyer.uid' => 'integer',
    'result.buyer.firstName' => 'string',
    'result.buyer.lastName' => 'string',
    'result.buyer.email' => 'string',
    'result.createdBy' => 'array',
    'result.createdBy.uid' => 'integer',
    'result.createdBy.firstName' => 'string',
    'result.createdBy.lastName' => 'string',
    'result.createdBy.email' => 'string',
    'result.notes' => 'string',
    'result.void' => 'boolean',
    'result.active' => 'boolean',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

return [
    'success' => [
        [
            'dataComment' => 'Success update receiving',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_UNVERIFIED,
                "warehouseId" => $warehouseId,
                "deliveryMethod" => $deliveryMethod,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "buyerId" => $user->id,
                "items" => $items = [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "expectedQuantity" => 1,
                        "serials" => [
                            $serial->id, $serial3->id, $serial4->id
                        ]
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ['receiptType' => Receipt::RECEIPT_TYPE_RECEIVING],
                ['itemId' => $item->id],
                ['deliveryMethod' => $deliveryMethod],
                //['trackingNumber' => $tracking->tracking_number],
                ["errors" => false],
                ['status' => Receipt::STATUS_UNVERIFIED],
                ['notes' => $notes]
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success update receiving with another buyer',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_UNVERIFIED,
                "warehouseId" => $warehouseId,
                "deliveryMethod" => $deliveryMethod,
                "trackingNumbers" => [
                    $tracking2->id
                ],
                "buyerId" => $user2->id,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "expectedQuantity" => 1,
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ['receiptType' => Receipt::RECEIPT_TYPE_RECEIVING],
                ['itemId' => $item->id],
                ['deliveryMethod' => $deliveryMethod],
                ['status' => Receipt::STATUS_UNVERIFIED],
                ['notes' => $notes]
            ],
            'responseType' => $responseType
        ]
    ],
    'successPO' => [
        [
            'dataComment' => 'Success update receiving',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_UNVERIFIED,
                "warehouseId" => $warehouseId,
                "deliveryMethod" => $deliveryMethod,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "buyerId" => $user->id,
                "items" => $items = [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "expectedQuantity" => 15
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ['receiptType' => Receipt::RECEIPT_TYPE_RECEIVING],
                ['itemId' => $item->id],
                ['deliveryMethod' => $deliveryMethod],
                ['status' => Receipt::STATUS_UNVERIFIED],
                ['notes' => $notes],
                ['receivedQuantity' => 10],
                ['expectedQuantity' => 15],
                ['wpo' => true]
            ],
            'responseType' => $responseType
        ],
    ],
    "checkBuyerReward" => [
        [
            'dataComment' => 'Check buyer rewards',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_VERIFIED,
                "warehouseId" => $warehouseId,
                "deliveryMethod" => $deliveryMethod,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "buyerId" => $user2->id,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "expectedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "receivedQuantity" => 1,
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ['receiptType' => Receipt::RECEIPT_TYPE_RECEIVING],
                ['itemId' => $item->id],
                ['deliveryMethod' => $deliveryMethod],
                ['status' => Receipt::STATUS_VERIFIED],
                ['notes' => $notes]
            ],
            'responseType' => $responseType
        ]
    ],
    'validationNotFound' => [
        [
            'dataComment' => 'Update receiving with empty id',
            'id' => ' ',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "trackingNumbers" => [
                    $tracking->tracking_number
                ],
                "buyerId" => $user->id,
                "items" => [
                    $item->sku
                ],
                "notes" => "test"
            ]
        ],
        [
            'dataComment' => 'Update receiving with incorrect id type',
            'id' => 'test',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_VERIFIED,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "trackingNumbers" => [
                    $tracking->tracking_number
                ],
                "buyerId" => $user->id,
                "items" => [
                    $item->sku
                ],
                "notes" => $notes
            ],
        ],
        [
            'dataComment' => 'Update receiving with not exist id',
            'id' => 999999,
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_VERIFIED,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "trackingNumbers" => [
                    $tracking->tracking_number
                ],
                "buyerId" => $user->id,
                "items" => [
                    $item->sku
                ],
                "notes" => $notes
            ],
        ]
    ],
    'validationUnprocessableEntity' => [
        [
            'dataComment' => 'Check update receiving with empty fields',
            'request' => [],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptType',
                        'message' => 'Receipt type cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],

                ]
            ]
        ],
        [
            'dataComment' => 'Check update receiving with incorrect data type',
            'request' => [
                "receiptType" => 'test',
                "status" => 'test',
                "warehouseId" => 'test',
                "deliveryMethod" => 'test',
                "trackingNumbers" => "test",
                "buyerId" => 'test',
                "items" => "test",
                "notes" => 999
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptType',
                        'message' => 'Receipt type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'receiptType',
                        'message' => 'The selected receipt type is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'The selected delivery method is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'The tracking numbers must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
                    ],
                    [
                        'field' => 'items',
                        'message' => 'The items must be an array.',
                        'code' => ErrorList::ARRAY_INVALID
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
            'dataComment' => 'Check update receiving with too long notes field',
            'request' => [
                "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
                "status" => Receipt::STATUS_VERIFIED,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "buyerId" => $user->id,
                "items" =>  [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25
                    ]
                ],
                "notes" => Str::random(2049)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check update with incorrect data',
            'request' => [
                "receiptType" => 3,
                "status" => 3,
                "warehouseId" => 9999,
                "deliveryMethod" => 3,
                "trackingNumbers" => [
                    9999
                ],
                "buyerId" => 0,
                "items" => [
                    [
                        "itemId" => 0,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25
                    ]
                ]
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'receiptType',
                        'message' => 'The selected receipt type is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'The selected delivery method is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Item ID is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Create receipt with serial with is_used=true',
            'request' => [
                "receiptType" => 2,
                "status" => 1,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method = Receipt::DELIVERY_SHIP_DIRECT,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "buyerId" => $user->id,
                "void" => 0,
                "active" => 1,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "serials" => [
                            $serial2->id
                        ]
                    ]
                ],
                "notes" => $notes = "test notes"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.serials',
                        'message' => 'Serial '.$serial2->serial.' has already been added to the received item.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ]
    ]
];
