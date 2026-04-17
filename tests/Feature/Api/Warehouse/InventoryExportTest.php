<?php

namespace Tests\Feature\Api\Warehouse;

use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class InventoryExportTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $warehouseId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/warehouse/' . $this->warehouseId . '/inventory/export';
    }

    public function testListSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->loginUser($user);
        $this->warehouseId = $warehouse->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }
}
