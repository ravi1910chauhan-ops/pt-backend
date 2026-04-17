<?php

namespace Tests\Feature\Api\Inventory;

use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class TotalInventoryTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/inventory-adjustment/total';
    }

    public function testTotalSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);

        InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'cost' => 100])->count(3)->create();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
