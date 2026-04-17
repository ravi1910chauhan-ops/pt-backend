<?php

namespace Tests\Unit;

use App\Models\Warehouse\Warehouse;
use App\Services\Warehouse\EnableWarehouseService;
use Database\Seeders\WarehouseTableSeeder;
use Tests\TestCase;

class EnableWarehouseServiceTest extends TestCase
{
    private const ENABLE_ACTION = true;
    private const DISABLE_ACTION = false;

    public function testEnableWarehouse()
    {
        $this->seed();
        $warehouse = Warehouse::where('id', WarehouseTableSeeder::WAREHOUSE_1)->first();
        $warehouse->status = Warehouse::STATUS_DISABLED;
        $warehouse->save();

        $status = (new EnableWarehouseService())->enable($warehouse, self::ENABLE_ACTION);
        $this->assertTrue($status && $warehouse->status == Warehouse::STATUS_ENABLED);
    }

    public function testDisableWarehouse()
    {
        $this->seed();
        $warehouse = Warehouse::where('id', WarehouseTableSeeder::WAREHOUSE_1)->first();
        $warehouse->status = Warehouse::STATUS_ENABLED;
        $warehouse->save();

        $status = (new EnableWarehouseService())->enable($warehouse, self::DISABLE_ACTION);
        $this->assertTrue($status && $warehouse->status == Warehouse::STATUS_DISABLED);
    }
}
