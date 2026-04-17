<?php

namespace Tests\Unit\services;

use App\Models\Warehouse\Warehouse;
use App\Services\Warehouse\UpdateWarehouseService;
use Tests\TestCase;
use Throwable;

class UpdateWarehouseServiceTest extends TestCase
{
    /**
     * @throws Throwable
     */
    public function testUpdate()
    {
        $warehouse = Warehouse::factory()->create();

        $oldWarehouseData = Warehouse::factory()->raw();

        $newWarehouseData = $this->prepareData($oldWarehouseData);

        $result = (new UpdateWarehouseService())->update($warehouse, $newWarehouseData);

        $this->assertEquals(true, $result instanceof Warehouse);
    }

    public function prepareData(array $oldWarehouseData): array
    {
        return [
            'warehouseId' => $oldWarehouseData['warehouse_id'],
            'wholesale' => $oldWarehouseData['wholesale'] ?? false,
            'address' => $oldWarehouseData['address'],
            'address2' => $oldWarehouseData['address2'] ?? null,
            'apt' => $oldWarehouseData['apt'] ?? null,
            'city' => $oldWarehouseData['city'],
            'state' => $oldWarehouseData['state'],
            'country' => $oldWarehouseData['country'],
            'zip' => $oldWarehouseData['zip'],
            'default' => false,
            'private' => false,
            'virtual' => false,
            'defaultWholesale' =>  false,
        ];
    }
}
