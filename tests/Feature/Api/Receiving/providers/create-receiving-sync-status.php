<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;

$warehouse = Warehouse::factory()->create();
$buyer = User::factory()->buyer()->create();

return [
    'dataComment' => 'Success create receipt',
    'request' => [
        // Receipt should be RECEIPT_TYPE_RECEIVING and have STATUS_VERIFIED in order to be synced
        "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
        "status" => Receipt::STATUS_VERIFIED,
        "warehouseId" => $warehouse->id,
        "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
        "trackingNumbers" => [],
        'void' => false,
        'active' => false,
        "buyerId" => $buyer->id,
        "items" => [],
        "notes" => "test1"
    ],
];
