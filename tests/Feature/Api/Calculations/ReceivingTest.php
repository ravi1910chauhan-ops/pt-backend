<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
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
class ReceivingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new receipt from receivieng is created by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testCreateReceiving()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['calculated_cost' => 12.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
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
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertEquals(2, $receipt->items_count);
        $this->assertEquals(7, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);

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
     * When the new receipt from receivieng is created by admin with empty item cost we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated
     */
    public function testCreateWithEmptyItemCost()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['cost' => null, 'commission' => 0, 'calculated_cost' => 0.00,]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => null,
                    "commission" => 0.00,
                ],
            ],
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $buyer->refresh();
        $warehouse->refresh();
        $item1->refresh();

        $this->assertEquals(1, $receipt->items_count);
        $this->assertEquals(4, $receipt->items_received_qty);
        $this->assertEquals(0, $receipt->items_expected_qty);

        $this->assertEquals(0.00, $receipt->total_cost);

        $this->assertEquals(4, $item1->inventory);
        $this->assertEquals(0.00, $item1->total_cost);

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(0.00, $buyer->balance);
    }


    /**
     * Scenario:
     * When the new receipt from receivieng is updated by admin we need to make sure that:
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
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['calculated_cost' => 12.01, 'cost' => 12.01, 'commission' => 0.03]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);
        $item3 = Item::factory()->create(['calculated_cost' => 14.02]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item3->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 14.06]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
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
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();


        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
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
     * When  receipt from receivieng is updated by admin and user is changed we need to make sure that:
     * 1) User balance of buyer1 is recalculated
     * 2) User balance of buyer2 is recalculated
     */
    public function testChangeBuyerOnUpdate()
    {
        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer1 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['buyer_id' => $buyer1->id, 'amount' => 100]);
        $buyer2 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['buyer_id' => $buyer2->id, 'amount' => 100]);

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer1->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ]
            ],
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();


        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer2->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 7,
                    "cost" => 22.05,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);

        $receipt->refresh();
        $buyer1->refresh();
        $buyer2->refresh();

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(100, $buyer1->balance);
        $this->assertEquals(254.63, $buyer2->balance); // (22.05+0.04)*7 + 100
    }

    /**
     * Scenario:
     * When  receipt from receivieng is updated by admin and user is changed to empty we need to make sure that:
     * 1) User balance of previuys buyer1 is recalculated
     */
    public function testChangeToEmptyBuyerOnUpdate()
    {
        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer1 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['buyer_id' => $buyer1->id, 'amount' => 100]);

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer1->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ]
            ],
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => null,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 7,
                    "cost" => 22.05,
                    "commission" => 0.04,
                ],
            ],
            "notes" => ""
        ]);

        $response->assertStatus(200);
        $receipt->refresh();
        $buyer1->refresh();

        // only receipt total cost is added to balance in this scenario
        $this->assertEquals(100, $buyer1->balance);
    }

    /**
     * Scenario:
     * When the new receipt from receiving list
     * is updated by receiver and tracking numbers are added we need to make sure that:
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

        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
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
     * When the new receipt from receiving list
     * is updated by receiver and tracking numbers are chenged we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 3) receipt total_cost is calculated
     * 4) User balance is recalculated and rewards for two tracking numbers are added
     */
    public function testUpdateTrackingNumberAndReward()
    {
        // arrange data
        // Scenario: Given admin updates a receipt and removes one of the two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore reward for one tracking number should be added

        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);
        $trackingNumber2 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);

        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber2->id
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);

        $response->assertStatus(200);
        $buyer->refresh();

        // 4*(22.02+0.04) + 0.05*1
        $this->assertEquals(88.29, $buyer->balance);
    }

    /**
     * Scenario:
     * When there was a payment with tracking number and reward and then user for receipt is changed, we need to check:
     *  1) User1 balance is recalculated and rewards are removed
     *  1) User2 balance is recalculated and rewards no rewards are taken into account
     */
    public function testRewardForTrackingNumberOnChangeBuyer()
    {
        // arrange data
        // Scenario: Given admin updates a receipt and removes one of the two tracking numbers for this receipt.
        // receipt is verified (buyer in receipt and in the tracking numbers is the same )
        // and therefore reward for one tracking number should be added

        $buyer1 = User::factory()->buyer()->create();
        $buyer2 = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer1->id]);
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer1->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer2->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);
        $response->assertStatus(200);
        $buyer1->refresh();
        $buyer2->refresh();

        // balance is recalculated and receipt amount and reward is removed
        $this->assertEquals(0.00, $buyer1->balance);
        // 4*(22.02+0.04) + 0 (rewards)
        $this->assertEquals(88.24, $buyer2->balance);
    }

    /**
     * Scenario:
     * When the new payment is created we need to make sure that:
     * 1) User balance is recalculated(because two tracking numbers are deleted from receipt)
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

        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receiving/{$receipt->id}", [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                ],
            ],
            "notes" => "test notes",
        ]);

        $response->assertStatus(200);
        $buyer->refresh();

        // 4*(22.02+0.04)+0(rewards)
        $this->assertEquals(88.24, $buyer->balance);
    }


    /**
     * Scenario:
     * When the new receipt from receivieng is updated by admin we need to make sure that:
     * 1) inventory of the item is recalculated
     * 2) total cost of the item is recalculated
     * 2) item calculated_cost is recalculated (only if no receipts)
     * 4) User balance is recalculated (recipt total_cost is removed from balance and rewards is removed otoo)
     */
    public function testDelete()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'cost' => 22.04, 'commission' => 0.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['calculated_cost' => 12.01, 'cost' => 12.04, 'commission' => 0.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        $trackingNumber1 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);
        $trackingNumber2 = TrackingNumber::factory()->createdByBuyer()->create(['buyer_id' => $buyer->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/receiving', [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $trackingNumber1->id,
                $trackingNumber2->id
            ],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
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
            "notes" => "test notes"
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $jsonResponse['result']['id']])->first();
        // (22.02+0.04)*4 + (14.05+0.04)*3 + (0.05+0.05)
        $this->assertEquals(130.61, $receipt->buyer->balance);

        $response = $this->send(self::METHOD_DELETE, '/receiving', [
            "id" => $receipt->id
        ]);
        $response->assertStatus(204);

        $buyer->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertEquals(10, $item1->inventory);
        $this->assertEquals(220.5, $item1->total_cost); // inventory * (cost+commission) = 10 * (22.04+0.01)
        $this->assertEquals(10, $item2->inventory);
        $this->assertEquals(120.5, $item2->total_cost);; // inventory * (cost+commission) = 10 * (12.04+0.01)

        $this->assertEquals(0, $buyer->balance);
    }
}
