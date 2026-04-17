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
class TrackingNumberTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new inventory adjustment is created we need to make sure that:
     */
    public function testCreate()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/tracking-number', [
            'trackingNumber' => '123459876521',
            'buyerId' => $buyer->id
        ]);

        // assert
        $response->assertStatus(200);

        $jsonResponse = $response->json();
        $trackingNumber = TrackingNumber::where(['id' => $jsonResponse['result']['created'][0]['id']])->first();

        $this->assertEquals(0, $trackingNumber->verified);
        $this->assertEquals(0, $trackingNumber->reward);
    }


    /**
     * Scenario:
     * When the new traking number was created after this tracking number was already added to receipt
     * Check that no rewards are added to used balance
     */
    public function testCreateAfterWasCreatedFromReceipt()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        $receipt = Receipt::factory()->create(['buyer_id' => $buyer->id, 'status'=> Receipt::STATUS_VERIFIED]);
        $trackingNumber = TrackingNumber::factory()->create([
            'tracking_number' => '123459876521',
            'received' => 1,
            'verified' => 1,
            'errors' => 0,
            'receipt_id' => $receipt->id,
            'created_by_buyer' => 0,
            'created_from_receipt' => 1,
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/tracking-number', [
            'trackingNumber' => $trackingNumber->tracking_number,
            'buyerId' => $buyer->id,
        ]);

        // assert
        $response->assertStatus(200);

        $jsonResponse = $response->json();
        $trackingNumber = TrackingNumber::where(['id' => $jsonResponse['result']['created'][0]['id']])->first();

        $this->assertEquals(1, $trackingNumber->verified);
        $this->assertEquals(0, $trackingNumber->reward);
        $this->assertEquals(0, $trackingNumber->errors);
    }

    /**
     * Scenario:
     * When the new traking number was created after this tracking number was already added to receipt
     * and with other buyer
     * Check that no rewards are added to used balance
     */
    public function testCreateAfterWasCreatedFromReceiptOtherBuyer()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        $buyer2 = User::factory()->buyer()->create();
        $receipt = Receipt::factory()->create(['buyer_id' => $buyer2->id, 'status'=> Receipt::STATUS_VERIFIED]);
        $trackingNumber = TrackingNumber::factory()->create([
            'tracking_number' => '123459876521',
            'received' => 1,
            'verified' => 1,
            'errors' => 0,
            'receipt_id' => $receipt->id,
            'created_by_buyer' => 0,
            'created_from_receipt' => 1,
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/tracking-number', [
            'trackingNumber' => $trackingNumber->tracking_number,
            'buyerId' => $buyer->id,
        ]);

        // assert
        $response->assertStatus(200);

        $jsonResponse = $response->json();
        $trackingNumber = TrackingNumber::where(['id' => $jsonResponse['result']['created'][0]['id']])->first();

        $this->assertEquals(1, $trackingNumber->verified);
        $this->assertEquals(0, $trackingNumber->reward);
        $this->assertEquals(1, $trackingNumber->errors);
    }


    /**
     * Scenario:
     * When the new traking number with rewards was deleted we need to check that:
     * 1) User balance has changed (because rewards were deleted)
     */
    public function testDelete()
    {
        // arrange data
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
                $trackingNumber1->id, $trackingNumber2->id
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

        $response = $this->send(self::METHOD_DELETE, "/tracking-number", [
            "id" => $trackingNumber1->id,
        ]);

        $response->assertStatus(204);
        $buyer->refresh();

        // 4*(22.02+0.04) + 0.05*1
        $this->assertEquals(88.29, $buyer->balance);
    }
}
