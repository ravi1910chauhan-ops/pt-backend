<?php

namespace Tests\Unit\services;

use App\Models\Inventory\InventoryAdjustment;
use App\Services\Inventory\DeleteInventoryAdjustmentService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Tests\TestCase;
use Throwable;

class DeleteInventoryAdjustmentServiceTest extends TestCase
{
    /**
     * @throws Throwable
     */
    public function testUpdate()
    {
        $this->seed();
        /** @var InventoryAdjustment $inventory */
        $inventory = InventoryAdjustment::factory()->create(
            [
                'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
                'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
                'item_id' => ItemTableSeeder::ITEM_1,
                'quantity' => 100,
                'cost' => 25.5,
            ]
        );

        $result = (new DeleteInventoryAdjustmentService())->delete($inventory);

        $this->assertDatabaseMissing('inventory_adjustments', ['id' => $inventory->id]);
    }
}
