<?php

namespace Tests\Feature\Api\Invoice;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\InvoiceTableSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateInvoiceTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/invoice/' . $this->itemId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->loginUser($user);
        $this->itemId = $invoice->id;

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }

        //Check that invoice_id was added to serials
        $items = $data['request']['items'];
        $serials = $items[0]['serials'];
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $invoiceId = $responseResult['result']['id'];
        $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[0], 'invoice_id' => $invoiceId]);
        $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[1], 'invoice_id' => $invoiceId]);
        $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[2], 'invoice_id' => $invoiceId]);
    }

    /** @test */
    public function testValidationItem()
    {
        $this->markTestSkipped('please review');
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->loginUser($user);
        $this->itemId = $invoice->id;

        foreach ($this->getProviderData('validationItem') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->markTestSkipped('please review');
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->loginUser($user);
        $this->itemId = $invoice->id;

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationId') as $data) {
            $this->itemId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
        }
    }

    /**
     * Scenario.
     * Given we create a new invoice with item and we add serial number to this item
     * We need to check that if serial is added to the item - invoice is marked with filter_has_serials = 1
     */
    public function testCheckFilterHasSerialsAfterUpdate()
    {
        // arrange data
        $wholesaler = User::factory()->wholesaler()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create();
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10]);
        $serial = Serial::factory()
            ->withHistory(['invoice_id' => null])
            ->create(['item_id' => $item1->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/invoice', [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_SALES_ORDER,
            "trackingNumbers" => [],
            "buyerId" => $wholesaler->id,
            "dueDate" => Carbon::now()->timestamp,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "quantity" => 4,
                    "price" => 20.01,
                ],
            ],
            "notes" => ''
        ]);

        $response->assertStatus(201);
        //Check that invoice_id was added to serials
        $responseResult = $response->json();
        $invoiceId = $responseResult['result']['id'];
        $this->assertDatabaseHas('invoices', ['id' => $invoiceId, 'filter_has_serials' => 0]);

        $response = $this->send(self::METHOD_PUT, "/invoice/{$invoiceId}", [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_SALES_ORDER,
            "trackingNumbers" => [],
            "buyerId" => $wholesaler->id,
            "dueDate" => Carbon::now()->timestamp,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "quantity" => 4,
                    "price" => 20.01,
                    "serials" => [
                        $serial->id,
                    ]
                ],
            ],
            "notes" => ''
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('invoices', ['id' => $invoiceId, 'filter_has_serials' => 1]);
    }



    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->itemId = $invoice->id;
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
