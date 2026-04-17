<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class InventoryItemTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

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
        return '/item/'.$this->itemId . '/inventory';
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('success') as $data) {
            $this->itemId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testAdjustmentSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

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
            'warehouseId' => WarehouseTableSeeder::WAREHOUSE_1,
            'sku' => $item->sku,
            'quantity' => 10,
            'notes' => 'Lorem ipsum',
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $adjustment = $responseResult['result']['id'];

        $this->itemId = $item->id;

        // Check quantity after adjustment was added
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["quantity" => 10]);

        //Edit adjustment
        $this->send('PUT', '/inventory-adjustment/'.$adjustment, [
            'warehouseId' => WarehouseTableSeeder::WAREHOUSE_1,
            'quantity' => 50,
            'notes' => 'Lorem ipsum',
        ]);

        // Check quantity after adjustment was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["quantity" => 50]);

        //Delete adjustment
        $this->send('DELETE', '/inventory-adjustment', [
            'id' => $adjustment
        ]);

        // Check quantity after adjustment was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["result" => []]);
    }

    public function testReceiptSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //Create new Item
        $item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();

        $this->itemId = $item->id;

        //Create receipt
        $response= $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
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
        $response->assertJsonFragment(["quantity" => 25]);

        //Edit receipt
        $this->send('PUT', '/receiving/'.$receipt, [
            "active" => true,
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "trackingNumbers" => [],
            'status' => 1,
            "buyerId" => UsersTableSeeder::USER_BUYER_1,
            "items" => [
                [
                    "itemId" => $item->id,
                    "receivedQuantity" => 80,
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
        $response->assertJsonFragment(["quantity" => 80]);

        //Delete receipt
        $this->send('DELETE', '/receiving/', [
            "id" => $receipt
        ]);

        // Check quantity after receipt was deleted
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["result" => []]);
    }

    public function testInvoiceSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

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
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'item_id' => $item->id,
            'quantity' => 50])->create();

        $this->itemId = $item->id;

        //Create invoice
        $response= $this->send( 'POST', '/invoice', [
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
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
        $response->assertJsonFragment(["quantity" => 40]);

        //Edit invoice
        $this->send('PUT', '/invoice/'.$invoice, [
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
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

        // Check quantity after adjustment was updated
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["quantity" => 30]);

        //Delete receipt
        $this->send('DELETE', '/invoice/', [
            "id" => $invoice
        ]);

        // Check quantity after receipt was deleted
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(["quantity" => 50]);
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
            $this->itemId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $this->itemId = $item->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
