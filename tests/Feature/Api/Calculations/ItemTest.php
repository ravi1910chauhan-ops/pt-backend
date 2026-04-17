<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Warehouse\Warehouse;
use Illuminate\Support\Carbon;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ItemTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new item is created we need to make sure that:
     * 1) calculated_cost is initially set to cost+commission
     * 2) calculated_cost_at is set to current date
     * 3) total_cost is 0
     * 4) inventory is 0
     */
    public function testCreate()
    {
        // arrange data
        $knownDate = Carbon::create(2023, 10, 14, 12, 50);
        Carbon::setTestNow($knownDate);
        $user = User::factory()->admin()->create();

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/item', [
            'upc' => '190198764690',
            'title' => 'Test title',
            'sku' => 'Test-sku',
            'cost' => 25.55,
        ]);

        // assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('items', ['upc' => '190198764690']);
        /** @var Item $item */
        $item = Item::where(['upc' => '190198764690'])->first();

        $this->assertEquals(25.55, $item->calculated_cost);
        $this->assertEquals($knownDate->timestamp, $item->calculated_cost_at);
        $this->assertEquals(0.00, $item->commission);
        $this->assertEquals(0, $item->inventory);
        $this->assertEquals(0, $item->total_cost);
    }


    /**
     * Scenario:
     * Given admin creates item but leaves the cost empty - we need to make sure that
     * 1) calculated_cost is initially set to cost+comission
     * 2) calculated_cost_at is set to current date
     * 3) total_cost is 0
     * 4) inventory is 0
     */
    public function testCreateNullCost()
    {
        // arrange data
        $knownDate = Carbon::create(2023, 10, 14, 12, 50);
        Carbon::setTestNow($knownDate);
        $user = User::factory()->admin()->create();

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/item', [
            'upc' => '190198764690',
            'title' => 'Test title',
            'sku' => 'Test-sku',
            'cost' => null,
            'price' => null,
            'commission' => 0.00
        ]);

        // assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('items', ['upc' => '190198764690']);
        /** @var Item $item */
        $item = Item::where(['upc' => '190198764690'])->first();

        $this->assertNull($item->cost);
        $this->assertNull($item->price);
        $this->assertEquals(0.00, $item->calculated_cost);
        $this->assertEquals($knownDate->timestamp, $item->calculated_cost_at);
        $this->assertEquals(0, $item->inventory);
        $this->assertEquals(0, $item->total_cost);

        $this->assertNotNull($item->calculated_cost);
        $this->assertNotNull($item->total_cost);
        $this->assertNotNull($item->inventory);
    }

    /**
     * Scenario:
     * When the new item is updated we need to make sure that:
     * 1) calculated_cost is  set to cost+commission only if there are no receipts
     * 2) calculated_cost_at is set to current date if there are no receipts
     * 3) total_cost is correctly recalculated when cost or commission is changed and there are no receipts
     * Note: we need to add some inventory (by inventory adjustment)
     * in order to check total cost calculations are correct
     */
    public function testUpdate()
    {
        // arrange data
        $knownDate = Carbon::create(2023, 10, 14, 12, 50);
        Carbon::setTestNow($knownDate);
        $user = User::factory()->admin()->create();
        $item = Item::factory()->create([
            "upc" => "123456789012",
            "sku" => "test 123456",
            "title" => "test 123456",
            'cost' => 30,
            'commission' => 3
        ]);
        // we need to add some inventory by creating inventory adjustment
        //(alternatively we can use receipts for the same purpose)
        // in order to check total cost calculations are correct
        $inventoryAdjustment = InventoryAdjustment::factory()
            ->create(['item_id' => $item->id, 'quantity' => 10, 'warehouse_id' => Warehouse::factory()]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_PUT, "/item/{$item->id}", [
            "sku" => "test 123456",
            "title" => "test 123456",
            "cost" => 200.01,
            "commission" => 0.05,
            "doubleVerify" => true,
            "serialRequired" => true,
            "upc" => "123456789012",
            "model" => "string",
            "partNumber" => "string",
            "brand" => "string",
            "asin" => "string",
            "requiredSerialLength" => 10,
            "description" => "string",
            "color" => "string",
            "dimension" => "10.5 - 50.2 - 45.4",
            "weight" => 50,
            "price" => 0.05,
            'boxTypeId' => null,
            "boxQuantity" => 2,
            "boxWeight" => 10,
            'sync' => true,
        ]);

        // assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('items', ['upc' => '123456789012']);
        /** @var Item $item */
        $item = Item::where(['upc' => '123456789012'])->first();

        $this->assertEquals(200.06, $item->calculated_cost);
        $this->assertEquals($knownDate->timestamp, $item->calculated_cost_at);
        $this->assertEquals(10, $item->inventory);
        $this->assertEquals(2000.6, $item->total_cost);
    }


    /**
     * Scenario:
     * When the new item is updated we need to make sure that:
     * 1) calculated_cost is not updated when there is at least one receipt
     * 2) calculated_cost_at is not updated when there is at least one receipt
     * 3) total_cost is correctly recalculated and uses old calculated price
     *
     *  Given admin updates the item and there are receipts with this item
     *  in this case calculated cost should stay the same as before operation - because it is updating only on cron
     */
    public function testCalculatedCostIsNotUpdatedIfThereAreReceipts()
    {
        // arrange data
        $knownDate = Carbon::create(2023, 10, 14, 12, 50);
        Carbon::setTestNow($knownDate);
        $user = User::factory()->admin()->create();
        $item = Item::factory()->create([
            "upc" => "123456789012",
            'calculated_cost' => 33,
        ]);
        // add inventory adjustment for easier check inventory calculations
        InventoryAdjustment::factory()->create(['item_id' => $item->id, 'quantity' => 10]);
        Receipt::factory()->create();
        ReceiptItem::factory()->create(['item_id' => $item->id, 'received_qty' => 5]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_PUT, "/item/{$item->id}", [
            "sku" => "test 123456",
            "title" => "test 123456",
            "cost" => 200.01,
            "commission" => 0.05,
            "doubleVerify" => true,
            "serialRequired" => true,
            "upc" => "123456789012",
            "model" => "string",
            "partNumber" => "string",
            "brand" => "string",
            "asin" => "string",
            "requiredSerialLength" => 10,
            "description" => "string",
            "color" => "string",
            "dimension" => "10.5 - 50.2 - 45.4",
            "weight" => 50,
            "price" => 0.05,
            'boxTypeId' => null,
            "boxQuantity" => 2,
            "boxWeight" => 10,
            'sync' => true,
        ]);

        // assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('items', ['upc' => '123456789012']);
        /** @var Item $item */
        $item = Item::where(['upc' => '123456789012'])->first();

        $this->assertEquals(33, $item->calculated_cost); // stays the same as before updating the item
        $this->assertNotEquals($knownDate->timestamp, $item->calculated_cost_at);
        $this->assertEquals(15, $item->inventory);
        $this->assertEquals(495, $item->total_cost); // 15*331
    }
}
