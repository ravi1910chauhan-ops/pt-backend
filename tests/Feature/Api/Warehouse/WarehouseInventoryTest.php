<?php

namespace Tests\Feature\Api\Warehouse;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class WarehouseInventoryTest extends ApiTestCase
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
        return '/warehouse/'.$this->warehouseId.'/inventory';
    }

    /** @test */
    public function testViewSuccess()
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

    /** @test */
    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $this->warehouseId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }
    }

    public function testPagination()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->loginUser($user);
        $this->warehouseId = $warehouse->id;

        for($i=0; $i<25; $i++) {
            $item = Item::factory()->create();
            InventoryAdjustment::factory([
                'warehouse_id' => $warehouse->id,
                'item_id' => $item->id,
                'quantity' => 3,])->create();
        }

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

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->loginUser($user);
        $this->warehouseId = $warehouse->id;

        $item1 = Item::factory(['sku' => 'test1', 'upc' => 111111111111, 'title' => 'Test title1'])->create();
        $item2 = Item::factory(['sku' => 'test2', 'upc' => 111111222222, 'title' => 'Test title2'])->create();

        InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item1->id,
            'quantity' => 3,
            'cost' => 100])->create();

        InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item2->id,
            'quantity' => 3])->create();

        //partial match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test1']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test2']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);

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

        //partial match search by title
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by title
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title1']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title2']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->warehouseId = $warehouse->id;
        $this->loginUser($user);

        for($i=0; $i<25; $i++) {
            $item = Item::factory()->create();
            InventoryAdjustment::factory([
                'warehouse_id' => $warehouse->id,
                'item_id' => $item->id,
                'quantity' => 3,])->create();
        }

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-created_at', $responseResult['result']);

        //Check sorting by fields
        $fields = ['sku', '-sku', 'status', '-status', 'inventory', '-inventory', 'cost', '-cost'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    /** @test */
    public function testAdjustmentSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //Create warehouse
        $warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test',
                'status' => Warehouse::STATUS_ENABLED
            ]
        )->create();

        //Create new Item
        $item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();

        //Add adjustment
        $response = $this->send('POST', '/inventory-adjustment/', [
            'warehouseId' => $warehouse->id,
            'sku' => $item->sku,
            'quantity' => 100,
            'notes' => 'Lorem ipsum',
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $adjustment = $responseResult['result']['id'];

        $this->warehouseId = $warehouse->id;

        // Check quantity after adjustment was added
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 100]);

        //Edit adjustment
        $this->send('PUT', '/inventory-adjustment/' . $adjustment, [
            'warehouseId' => $warehouse->id,
            'quantity' => -50,
            'notes' => 'Lorem ipsum',
        ]);

        // Check quantity after adjustment was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => -50]);
    }

    public function testReceiptSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //Create warehouse
        $warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test',
                'status' => Warehouse::STATUS_ENABLED
            ]
        )->create();

        //Create new Item
        $item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();

        $this->warehouseId = $warehouse->id;

        //Create receipt
        $response= $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "overrideNoBuyer" => false,
            "buyerId" => UsersTableSeeder::USER_BUYER_1,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item->id,
                    "receivedQuantity" => 25,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $receipt = $responseResult['result']['id'];

        // Check quantity after receipt was created
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 25]);

        //Edit receipt
        $this->send('PUT', '/receiving/'.$receipt, [
            "active" => true,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "trackingNumbers" => [],
            'status' => 1,
            "buyerId" => UsersTableSeeder::USER_BUYER_1,
            "items" => [
                [
                    "itemId" => $item->id,
                    "receivedQuantity" => 50,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        // Check quantity after adjustment was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 50]);

        //Delete receipt
        $this->send('DELETE', '/receiving/', [
            "id" => $receipt
        ]);
    }

    public function testInvoiceSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //Create warehouse
        $warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test',
                'status' => Warehouse::STATUS_ENABLED
            ]
        )->create();

        //Create new Item
        $item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();

        //Add adjustment
        InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item->id,
            'quantity' => 50])->create();

        $this->warehouseId = $warehouse->id;

        //Create invoice
        $response= $this->send( 'POST', '/invoice', [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_SALES_ORDER,
            "trackingNumbers" => [],
            "buyerId" => UsersTableSeeder::USER_WHOLESEALER,
            "dueDate" => time(),
            "items" => [
                [
                    "itemId" => $item->id,
                    "quantity" => 10,
                    "price" => 15,
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $invoice = $responseResult['result']['id'];

        // Check quantity after receipt was created
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 40]);

        //Edit invoice
        $this->send('PUT', '/invoice/'.$invoice, [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_SALES_ORDER,
            "trackingNumbers" => [],
            "buyerId" => UsersTableSeeder::USER_WHOLESEALER,
            "dueDate" => time(),
            "items" => [
                [
                    "itemId" => $item->id,
                    "quantity" => 20,
                    "price" => 15,
                ]
            ],
            "notes" => "test notes"
        ]);

        // Check quantity after invoice was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 30]);

        //Delete receipt
        $this->send('DELETE', '/invoice/', [
            "id" => $invoice
        ]);

        // Check quantity after invoice was deleted
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["inventory" => 50]);
    }


    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->warehouseId = $warehouse->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->warehouseId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }

}
