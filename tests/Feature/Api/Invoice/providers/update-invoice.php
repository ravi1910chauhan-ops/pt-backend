<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Support\Str;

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

$invoice = Invoice::factory(['status' => Invoice::STATUS_COMPLETE])->create();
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

//Serial with not Complete invoice
$invoice2 = Invoice::factory(['status' => Invoice::STATUS_SALES_ORDER])->create();

/** @var Serial $serial3 */
$serial5 = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => true
    ]
)->create();
SerialHistory::factory()->create(
    [
        'serial_id' => $serial5->id,
        'receipt_id' => null,
        'invoice_id' => $invoice2->id
    ]);

/** @var TrackingNumber $tracking */
$tracking1 = InvoiceTrackingNumber::factory()->create();

/** @var User $user */
$user = User::query()->where('id', UsersTableSeeder::USER_WHOLESEALER)->first();

InventoryAdjustment::factory([
    'created_by' => $user->id,
    'warehouse_id' => $warehouse->id,
    'quantity' => 100,
    'cost' => 1000,
    'item_id' => $item->id])->create();

$warehouseId = $warehouse->id;
$trackingId = $tracking1->id;
$userId = $user->id;
$dueDate = 10;
$itemId = $item->id;
$qty = 10;
$cost = 15;
$total = $qty * $cost;
$notes = "test notes";

return [
    'success' => [
        [
            'dataComment' => 'Success update invoice',
            'request' => [
                "warehouseId" => $warehouseId,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $trackingId
                ],
                "buyerId" => $userId,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $itemId,
                        "quantity" => $qty,
                        "price" => $cost,
                        "serials" => [
                            $serial->id, $serial2->id, $serial4->id, $serial5->id
                        ]
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                ['id' => $warehouseId],
                ['status' => Invoice::STATUS_SALES_ORDER],
                ['id' => $trackingId],
                ['id' => $userId],
                ['serial' => $serial->serial],
                ['serial' => $serial2->serial],
                ['serial' => $serial4->serial],
                ['serial' => $serial5->serial],
                ['dueDate' => $dueDate],
                ['itemId' => $itemId],
                ['quantity' => $qty],
                ['price' => $cost],
                ['total' => $total]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.id' => 'integer',
                'result.buyer' => 'array',
                'result.buyer.id' => 'integer',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'string|null',
                'result.buyer.lastName' => 'string|null',
                'result.buyer.email' => 'string',
                'result.status' => 'integer|null',
                'result.warehouse' => 'array',
                'result.warehouse.id' => 'integer',
                'result.warehouse.warehouseId' => 'string',
                'result.trackingNumbers' => 'array',
                'result.trackingNumbers.0.id' => 'integer',
                'result.trackingNumbers.0.trackingNumber' => 'string',
                'result.trackingNumbers.0.courierLogo' => 'string|null',
                'result.trackingNumbers.0.invoiceId' => 'string',
                'result.trackingNumbers.0.shippingDate' => 'integer|null',
                'result.trackingNumbers.0.receivedDate' => 'integer|null',
                'result.trackingNumbers.0.deliveredDate' => 'integer|null',
                'result.trackingNumbers.0.createdAt' => 'integer',
                'result.trackingNumbers.0.updatedAt' => 'integer',
                'result.items' => 'array',
                'result.items.0.id' => 'integer',
                'result.items.0.invoiceId' => 'integer',
                'result.items.0.itemId' => 'integer',
                'result.items.0.title' => 'string',
                'result.items.0.sku' => 'string',
                'result.items.0.upc' => 'string',
                'result.items.0.logo' => 'string|null',
                'result.items.0.quantity' => 'integer',
                'result.items.0.price' => 'integer',
                'result.items.0.createdAt' => 'integer',
                'result.items.0.updatedAt' => 'integer',
                'result.items.0.serials' => 'array',
                'result.items.0.serials.0.id' => 'integer',
                'result.items.0.serials.0.serial' => 'string',
                'result.items.0.serials.0.sku' => 'string',
                'result.items.0.serials.0.receiptId' => 'integer|null',
                'result.items.0.serials.0.invoiceId' => 'integer|null',
                'result.items.0.serials.0.buyer' => 'array',
                'result.total' => 'integer',
                'result.itemsCount' => 'integer|number',
                'result.itemsQuantity' => 'integer|number',
                'result.dueDate' => 'integer',
                'result.notes' => 'string',
                'result.createdBy' => 'array',
                'result.createdBy.uid' => 'integer',
                'result.createdBy.firstName' => 'string|null',
                'result.createdBy.lastName' => 'string|null',
                'result.createdBy.email' => 'string',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validationItem' => [
        [
            'dataComment' => 'Invalid quantity in the item.',
            'request' => [
                "warehouseId" => $warehouseId,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $trackingId
                ],
                "buyerId" => $userId,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $itemId,
                        "quantity" => 101,
                        "price" => $cost,
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Quantity must be no greater than 100.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                ]
            ],
        ],
        [
            'dataComment' => 'Invoice with invalid item.',
            'request' => [
                "warehouseId" => WarehouseTableSeeder::WAREHOUSE_4,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $trackingId
                ],
                "buyerId" => $userId,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $itemId,
                        "quantity" => $qty,
                        "price" => $cost,
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'There is no item NEW-SKU in the warehouse 4.',
                        'code' => ErrorList::ITEM_QUANTITY_REQUIRED
                    ],
                ]
            ],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update invoice with empty fields',
            'request' => [
                "warehouseId" => '',
                "status" => '',
                "trackingNumbers" => [
                    ''
                ],
                "buyerId" => '',
                "dueDate" => '',
                "items" => [
                    [
                        "itemId" => '',
                        "quantity" => '',
                        "price" => '',
                    ]
                ],
                "notes" => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'status',
                        'message' => 'Status cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Items.0.itemId cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'Quantity cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'items.0.price',
                        'message' => 'Price cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check update invoice with incorrect data type and value',
            'request' => [
                "warehouseId" => 'test',
                "status" => 'test',
                "trackingNumbers" => [
                    'test'
                ],
                "buyerId" => 'test',
                "dueDate" => 'test',
                "items" => [
                    [
                        "itemId" => 'test',
                        "quantity" => 'test',
                        "price" => 'test',
                    ]
                ],
                "notes" => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'dueDate',
                        'message' => 'Due date must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'buyerId',
                        'message' => 'Buyer id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'The notes must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'trackingNumbers',
                        'message' => 'Tracking numbers is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Items.0.itemId must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'Quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'items.0.price',
                        'message' => 'Price must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Check update invoice with string too short data type',
            'request' => [
                "warehouseId" => $warehouseId,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $trackingId
                ],
                "buyerId" => $userId,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $itemId,
                        "quantity" => 0,
                        "price" => 0.001,
                    ]
                ],
                "notes" => $notes
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.quantity',
                        'message' => 'Quantity must be no less than 1.',
                        'code' => ErrorList::NUMBER_TOO_SMALL
                    ],
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Quantity must be no greater than 0.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Check update invoice with string too long data type',
            'request' => [
                "warehouseId" => $warehouseId,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $trackingId
                ],
                "buyerId" => $userId,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $itemId,
                        "quantity" => 101,
                        "price" => 1000001,
                    ]
                ],
                "notes" => Str::random(2049)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'items.0.itemId',
                        'message' => 'Quantity must be no greater than 100.',
                        'code' => ErrorList::NUMBER_TOO_BIG
                    ],
                    [
                        'field' => 'items.0.price',
                        'message' => 'Price must be no greater than 1000000.',
                        'code' => ErrorList::NUMBER_TOO_BIG,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes should contain at most 2048 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ],
        ],
        [
            'dataComment' => 'Update invoice with serial with already used in another completed invoice',
            'request' => [
                "warehouseId" => $warehouse->id,
                "status" => Invoice::STATUS_SALES_ORDER,
                "trackingNumbers" => [
                    $tracking1->id
                ],
                "buyerId" => $user->id,
                "dueDate" => $dueDate,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "quantity" => 10,
                        "price" => 15,
                        "serials" => [
                            $serial3->id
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
                        'message' => 'Serial '.$serial3->serial.' has already been added to the outgoing item',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ]
    ],
    'validationId' => [
        [
            'dataComment' => 'Check wrong type id ',
            'id'=> 'test',
            'request' => []
        ],
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 9999999,
            'request' => []
        ],
        [
            'dataComment' => 'Check empty id ',
            'id'=> ' ',
            'request' => []
        ],
    ],
];
