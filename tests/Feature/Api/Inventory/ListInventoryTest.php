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

class ListInventoryTest extends ApiTestCase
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
        return '/inventory-adjustment';
    }

    public function testListSuccess()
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
            'item_id' => $item->id])->create();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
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
            'item_id' => $item->id])->count(25)->create();

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    public function testDefaultSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);

        $inventory = InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item->id])->count(4)->create();

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-id', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'sku', '-sku', 'quantity', '-quantity', 'cost', '-cost', 'totalCost', '-totalCost',
            'warehouseId', '-warehouseId', 'notes', '-notes', 'createdAt', '-createdAt', 'createdBy', '-createdBy'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $item1 = Item::factory(['upc' => 111111111111, 'sku' => 'test1'])->create();
        $item2 = Item::factory(['upc' => 111111222222, 'sku' => 'test2'])->create();
        InventoryAdjustment::factory([
            'item_id' => $item1->id,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN

        ])->create();
        InventoryAdjustment::factory([
            'item_id' => $item2->id,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN
        ])->create();

        //partial match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '111111']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '111111111111']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '222222']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test1']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test2']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);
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
