<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class InventoryAdjustmentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new inventory adjustment is created we need to make sure that:
     * 1) inventoryAdjustment total_cost is calculated correctly
     * 2) Item inventory is changed accordingly
     * 3) Item total_cost is changed accordingly
     */
    public function testCreate()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $warehouse = Warehouse::factory()->create(['total_cost' => 0, 'total_items' => 0]);
        $item = Item::factory()->create([
            'cost' => 102.12,
            'calculated_cost' => 101.12,
            'commission' => 0.01,
            'inventory' => 0
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/inventory-adjustment', [
            'warehouseId' => $warehouse->id,
            'sku' => $item->sku,
            'quantity' => 10,
            'notes' => 'Lorem ipsum',
        ]);

        // assert
        $response->assertStatus(201);

        $jsonResponse = $response->json();
        $inventoryAdjustment = InventoryAdjustment::where(['id' => $jsonResponse['result']['id']])->first();
        $warehouse->refresh();
        $item->refresh();

        $this->assertEquals(1011.20, $inventoryAdjustment->total_cost);

        $this->assertEquals(10, $item->inventory);
        $this->assertEquals(1021.30, $item->total_cost);
    }

    /**
     *  When the new inventory adjustment has negative quantity we need to make sure that:
     *  1) inventoryAdjustment total_cost is calculated correctly
     *  2) Item inventory is changed accordingly
     *  3) Item total_cost is changed accordingly
     */
    public function testCreateNegativeQuantity()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $warehouse = Warehouse::factory()->create(['total_cost' => 0, 'total_items' => 0]);
        $item = Item::factory()->create([
            'cost' => 102.12,
            'calculated_cost' => 101.12,
            'commission' => 0.01,
            'inventory' => 0
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_POST, '/inventory-adjustment', [
            'warehouseId' => $warehouse->id,
            'sku' => $item->sku,
            'quantity' => -10,
            'notes' => 'Lorem ipsum',
        ]);

        // assert
        $response->assertStatus(201);

        $jsonResponse = $response->json();
        $inventoryAdjustment = InventoryAdjustment::where(['id' => $jsonResponse['result']['id']])->first();
        $warehouse->refresh();
        $item->refresh();

        $this->assertEquals(-1011.20, $inventoryAdjustment->total_cost);

        $this->assertEquals(-10, $item->inventory);
        $this->assertEquals(-1021.30, $item->total_cost);
    }

    /**
     * Scenario:
     * When the inventory adjustment is updated (quanity or warehouse) we need to make sure that:
     * 1) inventoryAdjustment total_cost is calculated correctly
     * 2) Item inventory is changed accordingly
     * 3) Item total_cost is changed accordingly
     */
    public function testUpdate()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $warehouse = Warehouse::factory()->create(['total_cost' => 1011.20, 'total_items' => 10]);
        $item = Item::factory()->create([
            'calculated_cost' => 101.12,
            'cost' => 102.22,
            'inventory' => 10,
            'total_cost' => 1011.20
        ]);
        $inventoryAdjustment = InventoryAdjustment::factory()->create([
            'cost' => 101.12,
            'quantity' => 10,
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_PUT, "/inventory-adjustment/{$inventoryAdjustment->id}", [
            'warehouseId' => $warehouse->id,
            'quantity' => 20,
            'notes' => 'test',
        ]);

        // assert
        $response->assertStatus(200);
        // refreshing models to get actual data from db
        $inventoryAdjustment->refresh();
        $item->refresh();
        $warehouse->refresh();

        $this->assertEquals(2022.40, $inventoryAdjustment->total_cost);

        $this->assertEquals(20, $item->inventory);
        $this->assertEquals(2044.40, $item->total_cost);
    }


    /**
     * Scenario:
     * When inventory adjustment is deleted we need to make sure that:
     *  1) Item inventory is changed accordingly
     *  2) Item total_cost is changed accordingly
     */
    public function testDelete()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $warehouse = Warehouse::factory()->create();
        $item = Item::factory()->create([
            'calculated_cost' => 101.12,
            'inventory' => 30,
            'total_cost' => 3033.6,
            'cost' => 102.22,
            'commission' => 0.01,
        ]);
        $inventoryAdjustment1 = InventoryAdjustment::factory()->create([
            'cost' => 101.12,
            'quantity' => 10,
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id
        ]);
        $inventoryAdjustment2 = InventoryAdjustment::factory()->create([
            'cost' => 100,
            'quantity' => 20,
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id
        ]);

        // act
        $this->loginUser($user);
        $response = $this->send(self::METHOD_DELETE, "/inventory-adjustment", [
            'id' => $inventoryAdjustment1->id,
        ]);

        // assert
        $response->assertStatus(204);
        // refreshing models to get actual data from db
        $item->refresh();

        $this->assertEquals(20, $item->inventory);
        $this->assertEquals(2044.6, $item->total_cost); // (102.22+0.01)*20
    }
}
