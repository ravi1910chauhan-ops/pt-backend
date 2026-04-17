<?php

namespace Tests\Unit\services;

use App\Models\Inventory\InventoryAdjustment;
use App\Services\Inventory\UpdateInventoryAdjustmentService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Database\QueryException;
use Tests\TestCase;
use Throwable;

class UpdateInventoryAdjustmentServiceTest extends TestCase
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
            ]
        );

        $newInventoryData = $this->prepareData($inventory);

        $result = (new UpdateInventoryAdjustmentService())->update($inventory, $newInventoryData);

        $this->assertEquals(true, $result instanceof InventoryAdjustment);

        $this->expectException(QueryException::class);

        $result = (new UpdateInventoryAdjustmentService())->update($inventory, $this->prepareIncorrectData($inventory));
    }

    public function prepareData(InventoryAdjustment $oldInventoryData): array
    {
        return [
            'warehouseId' => $oldInventoryData['warehouse_id'],
            'quantity' => $oldInventoryData['quantity'],
            'notes' => $oldInventoryData['notes'],
        ];
    }

    public function prepareIncorrectData(): array
    {
        return [
            'warehouseId' => '12345678',
            'quantity' => 100,
            'notes' => null,
        ];
    }
}
