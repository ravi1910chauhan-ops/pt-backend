<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Models\Item\Item;
use Database\Seeders\UsersTableSeeder;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use Illuminate\Support\Str;
use App\Models\Invoice;

/** @var Warehouse $warehouse */
$warehouse = Warehouse::factory(
    [
        'warehouse_id' => 'Test',
        'status' => Warehouse::STATUS_ENABLED
    ]
)->create();

$warehouseDisable = Warehouse::factory(
    [
        'warehouse_id' => 'Test2',
        'status' => Warehouse::STATUS_DISABLED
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

$itemInactive = Item::factory(
    [
        'title' => 'Inactive item',
        'sku' => 'Inactive item',
        'status' => Item::STATUS_DISABLED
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
$tracking1 = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER, 'rejected' => false]);
$tracking2 = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_WHOLESEALER, 'created_by' => UsersTableSeeder::USER_WHOLESEALER, 'rejected' => false]);
$trackingReceived = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER, 'received' => true, 'rejected' => false]);
$trackingRejected = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER, 'received' => true, 'rejected' => true]);

/** @var User $user */
$user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->first();
$userInactive = User::query()->where('id', UsersTableSeeder::USER_BLOCKED)->first();
$method = Receipt::DELIVERY_SHIP_DIRECT;
$notes = "test notes";


return [
    'success' => [
        [
            'dataComment' => 'Success update receipt',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method,
                "overrideNoTracking" => false,
                "trackingNumbers" => [
                    $tracking1->id
                ],
                "overrideNoBuyer" => false,
                "buyerId" => $user->id,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => $qty = 10,
                        "cost" => $cost = 15,
                        "commission" => $commission = 25,
                        "serials" => [
                            $serial->id,
                            $serial3->id,
                            $serial4->id
                        ]
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ["warehouseId" => $warehouse->warehouse_id],
                ["trackingNumber" => $tracking1->tracking_number],
                ["status" => 1],
                ["deliveryMethod" => $method],
                ["receivedQuantity" => $qty],
                ["total" => $qty * ($cost + $commission)],
                ["notes" => $notes]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.receiptType' => 'integer',
                'result.status' => 'integer',
                'result.total' => 'integer|double',
                'result.itemsCount' => 'integer',
                'result.itemsQuantity' => 'integer',
                'result.warehouse.id' => 'integer',
                'result.warehouse.warehouseId' => 'string',
                'result.deliveryMethod' => 'integer',
                'result.trackingNumbers.0.id' => 'integer|null',
                'result.trackingNumbers.0.trackingNumber' => 'string',
                'result.trackingNumbers.0.received' => 'boolean',
                'result.trackingNumbers.0.verified' => 'boolean',
                'result.trackingNumbers.0.errors' => 'boolean',
                'result.trackingNumbers.0.reward' => 'boolean',
                'result.trackingNumbers.0.rejected' => 'boolean',
                'result.trackingNumbers.0.notes' => 'string',
                'result.trackingNumbers.0.receiptId' => 'integer',
                'result.trackingNumbers.0.itemId' => 'integer|null',
                'result.trackingNumbers.0.courierLogo' => 'string|null',
                'result.trackingNumbers.0.createdBy' => 'array',
                'result.trackingNumbers.0.createdBy.uid' => 'integer',
                'result.trackingNumbers.0.createdBy.firstName' => 'string',
                'result.trackingNumbers.0.createdBy.lastName' => 'string',
                'result.trackingNumbers.0.createdBy.email' => 'string',
                'result.trackingNumbers.0.orderNumber' => 'string|null',
                'result.trackingNumbers.0.orderAmount' => 'string|null',
                'result.trackingNumbers.0.createdAt' => 'integer',
                'result.trackingNumbers.0.updatedAt' => 'integer',
                'result.items' => 'array',
                'result.items.0.id' => 'integer',
                'result.items.0.receiptId' => 'integer',
                'result.items.0.itemId' => 'integer',
                'result.items.0.quantity' => 'integer',
                'result.items.0.cost' => 'integer',
                'result.items.0.commission' => 'integer',
                'result.items.0.createdAt' => 'integer',
                'result.items.0.updatedAt' => 'integer',
                'result.items.0.serials' => 'array',
                'result.items.0.serials.0.id' => 'integer',
                'result.items.0.serials.0.serial' => 'string',
                'result.items.0.serials.0.sku' => 'string',
                'result.items.0.serials.0.receiptId' => 'integer',
                'result.items.0.serials.0.invoiceId' => 'integer|null',
                'result.items.0.serials.0.buyer' => 'array',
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
                'result.updatedAt' => 'integer'
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create receipt with empty fields (without steps)',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'step',
                        'message' => 'Step cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with empty fields (2 steps)',
            'request' => [
                'step' => 2
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with empty fields (2 steps)',
            'request' => [
                'step' => 3
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoBuyer',
                        'message' => 'Override no buyer cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with empty fields (2 steps)',
            'request' => [
                'step' => 4
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoBuyer',
                        'message' => 'Override no buyer cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoItems',
                        'message' => 'Override no items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'Items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with empty fields and incorrect step',
            'request' => [
                'step' => 5
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoBuyer',
                        'message' => 'Override no buyer cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoItems',
                        'message' => 'Override no items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'Items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with empty fields and incorrect step',
            'request' => [
                'step' => 6
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'step',
                        'message' => 'Step must be no greater than 5.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoBuyer',
                        'message' => 'Override no buyer cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'overrideNoItems',
                        'message' => 'Override no items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'Items cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with incorrect data type',
            'request' => [
                "step" => 5,
                "warehouseId" => 'test',
                "deliveryMethod" => "test",
                "overrideNoTracking" => 'test',
                "trackingNumbers" => "test",
                "overrideNoBuyer" => 'test',
                "buyerId" => 'test',
                "overrideNoItems" => 'test',
                "items" => 'test',
                "notes" => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'Delivery method must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'deliveryMethod',
                        'message' => 'The selected delivery method is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'overrideNoTracking',
                        'message' => 'Override no tracking must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'The tracking numbers must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ],
                    [
                        'field' => 'overrideNoBuyer',
                        'message' => 'Override no buyer must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'overrideNoItems',
                        'message' => 'Override no items must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID,
                    ],
                    [
                        'field' => 'items',
                        'message' => 'The items must be an array.',
                        'code' => ErrorList::ARRAY_INVALID,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create receipt with disabled warehouse id, incorrect buyerId, different
            buyers for tracking number, disable item',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouseDisable->id,
                "deliveryMethod" => 1,
                "overrideNoTracking" => false,
                "trackingNumbers" => [
                    $tracking1->id, $tracking2->id,
                ],
                "overrideNoBuyer" => false,
                "buyerId" => 999,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $itemInactive->id,
                        "receivedQuantity" => 10,
                        "cost" => 25,
                        "commission" => 25,
                        "serials" => []
                    ]
                ],
                "notes" => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'The tracking numbers are connected to different buyers.',
                        'code' => ErrorList::STRING_SIZE,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => 1,
                "overrideNoTracking" => true,
                "overrideNoBuyer" => false,
                "buyerId" => $user->id,
                "overrideNoItems" => true,
                "notes" => Str::random(3000)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check than TN not received',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => 1,
                "overrideNoTracking" => false,
                "trackingNumbers" => [
                    $trackingReceived->id
                ],
                "overrideNoBuyer" => false,
                "buyerId" => $user->id,
                "overrideNoItems" => true,
                "notes" => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'The tracking number is already used.',
                        'code' => ErrorList::STRING_SIZE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check required items validation',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => 1,
                "overrideNoTracking" => true,
                "overrideNoBuyer" => false,
                "buyerId" => $userInactive->id,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $item->id
                    ]
                ],
                "notes" => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.receivedQuantity',
                        'message' => 'Items.0.receivedQuantity cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Create receipt with rejected tracking number',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "overrideNoTracking" => false,
                "trackingNumbers" => [
                    $trackingRejected->id
                ],
                "overrideNoBuyer" => false,
                "buyerId" => $user->id,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => 10,
                        "cost" => 15,
                        "commission" => 25,
                        "serials" => []
                    ]
                ],
                "notes" => "test notes"
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'The tracking number is already used.',
                        'code' => ErrorList::RECEIPT_TRACKING_ERROR,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Create receipt with serial with is used in another receipt',
            'request' => [
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method,
                "overrideNoTracking" => true,
                "overrideNoBuyer" => false,
                "buyerId" => $user->id,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "receivedQuantity" => $qty = 10,
                        "cost" => $cost = 15,
                        "commission" => $commission = 25,
                        "serials" => [
                            $serial2->id
                        ]
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.serials',
                        'message' => 'Serial '.$serial2->serial.' has already been added to the received item.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ]
    ],
    'validationNotFound' => [
        [
            'id' => ' ',
            'request' => [
                'dataComment' => 'Update receiving with empty id',
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method,
                "overrideNoTracking" => true,
                "trackingNumbers" => [],
                "overrideNoBuyer" => true,
                "buyerId" => $user->id,
                "overrideNoItems" => true,
                "items" => [],
                "notes" => $notes
            ]
        ],
        [
            'dataComment' => 'Update receiving with incorrect id type',
            'id' => 'test',
            'request' => [
                'dataComment' => 'Update receiving with empty id',
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method,
                "overrideNoTracking" => true,
                "trackingNumbers" => [],
                "overrideNoBuyer" => true,
                "buyerId" => $user->id,
                "overrideNoItems" => true,
                "items" => [],
                "notes" => $notes
            ]
        ],
        [
            'dataComment' => 'Update receiving with not exist id',
            'id' => 999999,
            'request' => [
                'dataComment' => 'Update receiving with empty id',
                "step" => 5,
                "warehouseId" => $warehouse->id,
                "deliveryMethod" => $method,
                "overrideNoTracking" => true,
                "trackingNumbers" => [],
                "overrideNoBuyer" => true,
                "buyerId" => $user->id,
                "overrideNoItems" => true,
                "items" => [],
                "notes" => $notes
            ]
        ]
    ],
];
