<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Services\Inventory\CreateInventoryAdjustmentService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use ErrorException;
use Tests\TestCase;

class CreateInventoryAdjustmentServiceTest extends TestCase
{
    public function testCreate()
    {
        $this->seed();
        $data = $this->prepareData();
        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();

        $result = (new CreateInventoryAdjustmentService())->create($data, $user);

        $this->assertEquals(true, $result instanceof InventoryAdjustment);

        $this->expectException(ErrorException::class);

        $result = (new CreateInventoryAdjustmentService())->create($this->prepareIncorrectData(), $user);
    }

    public function prepareData(): array
    {
        return [
            'warehouseId' => WarehouseTableSeeder::WAREHOUSE_1,
            'sku' => Item::where('id', ItemTableSeeder::ITEM_1)->first()->sku,
            'quantity' => 500,
            'notes' => 'Lorem ipsum',
        ];
    }

    public function prepareIncorrectData(): array
    {
        return [
            'warehouseId' => '12345678',
            'sku' => '12345678',
            'quantity' => 500,
            'notes' => 'Lorem ipsum',
        ];
    }
}
