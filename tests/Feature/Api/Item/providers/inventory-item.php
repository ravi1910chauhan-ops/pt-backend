<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Receipt\CreateReceiptService;
use Database\Seeders\UsersTableSeeder;

/** @var Warehouse $warehouse */
$warehouse = Warehouse::factory()->create();

/** @var TrackingNumber $tracking */
$tracking = TrackingNumber::factory()->create(['created_by' => UsersTableSeeder::USER_BUYER]);

/** @var Item $item */
$item = Item::factory(
    [
        "cost" => $cost = 30,
        "commission" => $commission = 45,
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
        "warehouseId" => $warehouse->id,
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
                "receivedQuantity" => $quantity = 10,
                "cost" => 15,
                "commission" => 25,
                "serials" => [
                    $serial->id,
                ]
            ]
        ]
    ],
    $receiver
);

$itemCost = $quantity*($cost + $commission);

return [
    'success' => [
        [
            'dataComment' => 'Success view item inventory',
            'request' => [
                'id' => $item->id
            ],
            'response' => [
                ['warehouseId' => $warehouse->warehouse_id],
                ['quantity' => $quantity],
                ['cost' => $itemCost]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.warehouseId' => 'string|null',
                'result.0.quantity' => 'integer|null',
                'result.0.cost' => 'double|integer|null',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'View item inventory with empty id',
            'request' => [
                'id' => ' '
            ],
            'response' => []
        ],
        [
            'dataComment' => 'View item inventory with incorrect id',
            'request' => [
                'id' => 999999
            ],
            'response' => []
        ],
        [
            'dataComment' => 'View item inventory with wrong id type',
            'request' => [
                'id' => 'test'
            ],
            'response' => []
        ]
    ]
];
