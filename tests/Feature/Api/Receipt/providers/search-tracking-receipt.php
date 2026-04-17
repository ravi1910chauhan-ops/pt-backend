<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Receipt\CreateReceiptService;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;

/** @var TrackingNumber $tracking */
$tracking = TrackingNumber::factory()->create(['created_by' => UsersTableSeeder::USER_BUYER]);

$tracking2 = TrackingNumber::factory()->create(['created_by' => UsersTableSeeder::USER_BUYER]);


/** @var Item $item */
$item = Item::factory(
    [
        'upc' => $upcItem = '123456789012',
        'title' => $titleItem = 'New title',
        'sku' => $scuItem = 'New-sku',
    ]
)->create();

/** @var Serial $serial */
$serial = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => false
    ]
)->create();

/** @var User $receiver */
$receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->first();
$receipt = (new CreateReceiptService())->create(
    [
        "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
        "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
        "overrideNoTracking" => false,
        "trackingNumbers" => [
            $tracking->id
        ],
        "overrideNoBuyer" => false,
        "buyerId" => UsersTableSeeder::USER_BUYER,
        "overrideNoItems" => false,
        "items" => [
            [
                "itemId" => $item->id,
                "receivedQuantity" => $qty = 10,
                "cost" => $cost = 15,
                "commission" => 25,
                "serials" => [
                    $serial->id,
                ]
            ]
        ]
    ],
    $receiver
);

return [
    'success' => [
        [
            'dataComment' => 'Success create receipt',
            'request' => [
                "trackingNumber" => $tracking->tracking_number,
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
                'result.itemsReceivedQuantity' => 'integer',
               // 'result.warehouse.id' => 'integer',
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
                'result.items.0.receivedQuantity' => 'integer',
                'result.items.0.cost' => 'integer|double',
                'result.items.0.commission' => 'integer|double|null',
                'result.items.0.createdAt' => 'integer',
                'result.items.0.updatedAt' => 'integer',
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
            'dataComment' => 'Check TN with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Tracking number cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check TN with incorrect type',
            'request' => [
                'trackingNumber' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'The tracking number must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check TN with incorrect type',
            'request' => [
                'trackingNumber' => $tracking2->tracking_number
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'trackingNumber',
                        'message' => 'Sorry, there are no search results. Please try a different search.',
                        'code' => ErrorList::EXIST_INVALID
                    ]
                ]
            ]
        ]
    ]
];
