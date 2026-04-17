<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class ReceiptTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new receipt from RT is created by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testCreateReceipt()
    {
        // arrange data
        //  create two items and warehouse, and several inventory adjustments for easier inventory check
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['calculated_cost' => 12.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
                [
                    "itemId" => $item2->id,
                    "receivedQuantity" => 3,
                    "cost" => 14.05,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);
        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();
        $receiptItem1 = $receipt->items()->where(['item_id' => $item1->id])->first();
        $receiptItem2 = $receipt->items()->where(['item_id' => $item2->id])->first();

        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertEquals(2, $receipt->items_count);
        $this->assertEquals(7, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);

        $this->assertEquals(88.24, $receiptItem1->total_cost); // (22.02+0.04)*4
        $this->assertEquals(42.27, $receiptItem2->total_cost);

        //  (22.02+0.04)*4 + (14.05+0.04)*3 = 88,24 + 42,27 = 130,51
        $this->assertEquals(130.51, $receipt->total_cost);

        $this->assertEquals(14, $item1->inventory);
        $this->assertEquals(308.14, $item1->total_cost); // inventory * calculated cost = 14 * 22.01
        $this->assertEquals(13, $item2->inventory);
        $this->assertEquals(156.13, $item2->total_cost);; // inventory * calculated cost = 13 * 12.01

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(130.51, $buyer->balance);
    }


    /**
     * Scenario:
     * When the new receipt from RT is created by receiver we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testCreateReceiptByReceiver()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $receiver = User::factory()->receiver()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()
            ->create(['calculated_cost' => 22.01, 'cost' => 10.01, 'commission' => 0.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()
            ->create(['calculated_cost' => 12.01, 'cost' => 5.01, 'commission' => 0.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        // act
        $this->loginUser($receiver);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02, // even receiver passes some values - values from the Item will be used instead
                    "commission" => 0.04, // even receiver passes some values- values from the Item will be used instead
                ],
                [
                    "itemId" => $item2->id,
                    "receivedQuantity" => 3,
                    "cost" => 14.05,  // even receiver passes some values - values from the Item will be used instead
                    "commission" => 0.04, // even receiver passes some values- values from the Item will be used instead
                ],
            ],
            "notes" => ""
        ]);
        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();
        $receiptItem1 = $receipt->items()->where(['item_id' => $item1->id])->first();
        $receiptItem2 = $receipt->items()->where(['item_id' => $item2->id])->first();

        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertEquals(2, $receipt->items_count);
        $this->assertEquals(7, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);

        $this->assertEquals(40.08, $receiptItem1->total_cost); // (10.01+0.01)*4
        $this->assertEquals(15.06, $receiptItem2->total_cost); // (5.01+0.01)*3

        //  40.08 + 15.06
        $this->assertEquals(55.14, $receipt->total_cost);

        $this->assertEquals(14, $item1->inventory);
        $this->assertEquals(308.14, $item1->total_cost); // inventory * calculated cost = 14 * 22.01
        $this->assertEquals(13, $item2->inventory);
        $this->assertEquals(156.13, $item2->total_cost);; // inventory * calculated cost = 13 * 12.01

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(55.14, $buyer->balance);
    }

    /**
     * Scenario:
     * When the new receipt from RT is updated by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testUpdate()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()
            ->create(['calculated_cost' => 12.01, 'cost' => 12.01, 'commission' => 0.03, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);
        $item3 = Item::factory()->create(['calculated_cost' => 14.02, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item3->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 14.06]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
                [
                    "itemId" => $item2->id,
                    "receivedQuantity" => 3,
                    "cost" => 14.05,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();


        $response = $this->send(self::METHOD_PUT, "/receipt/{$receipt->id}", [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 7,
                    "cost" => 22.05,
                    "commission" => 0.04,
                ],
                [
                    "itemId" => $item3->id,
                    "receivedQuantity" => 6,
                    "cost" => 13.03,
                    "commission" => 0.07,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);

        $receipt->refresh();
        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();
        $item3->refresh();

        $this->assertEquals(2, $receipt->items_count);
        $this->assertEquals(13, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);
        //  (22.05+0.04)*7 + (13.03+0.07)*6 = 154.63 + 78.6 = 233.23
        $this->assertEquals(233.23, $receipt->total_cost);

        $this->assertEquals(17, $item1->inventory);
        $this->assertEquals(374.17, $item1->total_cost); // inventory * calculated cost = 17 * 22.01
        $this->assertEquals(10, $item2->inventory);
        // inventory * calculated cost (as cost+comission sinse item has no receipts) = 10 * (12.01+0.03)
        $this->assertEquals(120.40, $item2->total_cost);
        $this->assertEquals(16, $item3->inventory);
        $this->assertEquals(224.32, $item3->total_cost); // inventory * calculated cost = 16 * 14.02

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(233.23, $buyer->balance);
    }


    /**
     * Scenario:
     * When the new receipt from RT is updated by receiver we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testUpdateByReceiver()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $receiver = User::factory()->receiver()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()
            ->create(['calculated_cost' => 22.01, 'cost' => 10.01, 'commission' => 0.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()
            ->create(['calculated_cost' => 12.01, 'cost' => 12.01, 'commission' => 0.03, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);
        $item3 = Item::factory()
            ->create(['calculated_cost' => 14.02, 'cost' => 10.03, 'commission' => 0.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item3->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 14.06]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 15.01,
                    "commission" => 0.02,
                ],
                [
                    "itemId" => $item2->id,
                    "receivedQuantity" => 3,
                    "cost" => 15.01,
                    "commission" => 0.03,
                ],
            ],
            "notes" => ""
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $this->loginUser($receiver);
        $response = $this->send(self::METHOD_PUT, "/receipt/{$receipt->id}", [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 7,
                    "cost" => 22.05,
                    "commission" => 0.04,
                ],
                [
                    "itemId" => $item3->id,
                    "receivedQuantity" => 6,
                    "cost" => 13.03,
                    "commission" => 0.07,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);

        $receipt->refresh();
        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();
        $item3->refresh();

        $this->assertEquals(2, $receipt->items_count);
        $this->assertEquals(13, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);
        // (15.01+0.02)*7 + (10.03+0.01)*6 = 105.21 + 60.24 = 165.45
        $this->assertEquals(165.45, $receipt->total_cost);

        $this->assertEquals(17, $item1->inventory);
        $this->assertEquals(374.17, $item1->total_cost); // inventory * calculated cost = 17 * 22.01
        $this->assertEquals(10, $item2->inventory);
        // inventory * calculated cost (as cost+comission sinse item has no receipts) = 10 * (12.01+0.03)
        $this->assertEquals(120.40, $item2->total_cost);
        $this->assertEquals(16, $item3->inventory);
        $this->assertEquals(224.32, $item3->total_cost); // inventory * calculated cost = 16 * 14.02

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(165.45, $buyer->balance);
    }

    /**
     * Scenario:
     * When the new receipt from RT is updated by receiver and tracking numbers are added we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated and rewards for two tracking numbers are added
     */
    public function testAddTrackingNumberAndReward()
    {
        // arrange data
        // Scenario: Given admin creates a receipt and adds two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore rewards should be added
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);
        $trackingNumber2 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);

        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $buyer->refresh();

        // 4*(22.02+0.04) + 0.05*2
        $this->assertEquals(88.34, $buyer->balance);
    }

    /**
     * Scenario:
     * When the new receipt from RT is updated by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated and rewards for one tracking numbers are added
     */
    public function testUpdateTrackingNumberAndReward()
    {
        // arrange data
        // Scenario: Given admin updates a receipt and removes one of the two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore reward for one tracking number should be added

        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);
        $trackingNumber2 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);

        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receipt/{$receipt->id}", [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $trackingNumber2->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);
        $buyer->refresh();

        // 4*(22.02+0.04) + 0.05*1
        $this->assertEquals(88.29, $buyer->balance);
    }

    /**
     * Scenario:
     * When the new receipt from RT is updated by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4)User balance is recalculated(because two tracking numbers are deleted from receipt)
     */
    public function testDeleteTrackingNumberAndReward()
    {
        // arrange data
        // Scenario: Given admin updates a receipt and removes one of the two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore reward for one tracking number should be added
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);
        $trackingNumber2 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);

        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'serial_required' => false]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receipt/{$receipt->id}", [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => false,
            "trackingNumbers" => [],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);
        $buyer->refresh();

        // 4*(22.02+0.04)+0(rewards)
        $this->assertEquals(88.24, $buyer->balance);
    }

    /**
     * Scenario:
     * When the new Item is created from Receipt we need to make sure that:
     *  1) Item cost is null
     *  2) Item price is null
     *  3) Item commission is 0.00
     *  4) Item inventory is 0
     *  4) Item calculated_cost is 0
     *  5) Item total_cost is 0
     */
    public function testAddItemByUpcFromReceipt()
    {
        // arrange data
        // Scenario: Given admin creates a receipt and adds two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore rewards should be added
        $receiver = User::factory()->receiver()->create();

        // act
        $this->loginUser($receiver);
        $response = $this->send(self::METHOD_POST, '/receipt/item', [
            'upc' => '190198764690',
            'sync' => 1
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        $item = Item::where(['id' => $jsonResponse['result']['id']])->first();

        $this->assertEquals('190198764690', $item->upc);
        $this->assertNull($item->cost);
        $this->assertNull($item->price);
        $this->assertEquals(0, $item->total_cost);
        $this->assertEquals(0, $item->inventory);
        $this->assertEquals(0, $item->calculated_cost);

        $this->assertNotNull($item->total_cost);
        $this->assertNotNull($item->inventory);
        $this->assertNotNull($item->calculated_cost);
    }
}
