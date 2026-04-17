<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\Warehouse\Warehouse;
use Carbon\Carbon;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class InvoiceTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new invoice is created we need to make sure that:
     * 1) Invoice total_cost is calculated correctly
     * 2) Invoice total_items is calculated correctly
     * 3) Invoice total_quantity is calculated correctly
     * 4) Item inventory is recalculated
     * 5) Item total_cost is recalculated
     * 6) User balance is recalculated
     */
    public function testCreate()
    {
        // arrange data
        // Given admin creates an completed invoice(only completed invoice impacts user balance)
        // that consist couple of items that are strored on the same warehouse

        $wholesaler = User::factory()->wholesaler()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['cost' => 22.01, 'commission' => 0.00]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['cost' => 12.01, 'commission' => 0.00]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        $invoiceTrackingNumber = InvoiceTrackingNumber::factory()
            ->create(["tracking_number" => "55556667676567575677", "invoice_id" => null]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/invoice', [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_COMPLETE,
            "trackingNumbers" => [
                $invoiceTrackingNumber->id
            ],
            "buyerId" => $wholesaler->id,
            "dueDate" => Carbon::now()->timestamp,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "quantity" => 4,
                    "price" => 20.01,
                ],
                [
                    "itemId" => $item2->id,
                    "quantity" => 3,
                    "price" => 10.05,
                ]
            ],
            "notes" => ''
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Invoice $invoice */
        $invoice = Invoice::where(['id' => $jsonResponse['result']['id']])->first();

        $wholesaler->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(7, $invoice->items_quantity);
        $this->assertEquals(110.19, $invoice->total_cost);

        $this->assertEquals(6, $item1->inventory);
        $this->assertEquals(132.06, $item1->total_cost); // inventory * calculated cost = 6 * 22.01
        $this->assertEquals(7, $item2->inventory);
        $this->assertEquals(84.07, $item2->total_cost); // inventory * calculated cost = 7 * 12.01

        $this->assertEquals(-110.19, $wholesaler->balance);
    }

    /**
     * Scenario:
     * When the new invoice is updated we need to make sure that:
     * 1) Invoice total_cost is calculated correctly
     * 2) Invoice total_items is calculated correctly
     * 3) Invoice total_quantity is calculated correctly
     * 4) Item inventory is recalculated
     * 5) Item total_cost is recalculated
     * 6) User balance is recalculated
     */
    public function testUpdate()
    {
        // arrange data
        $wholesaler = User::factory()->wholesaler()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['cost' => 22.01, 'commission' => 0.00]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);
        $item2 = Item::factory()->create(['cost' => 12.02, 'commission' => 0.00]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);
        $item3 = Item::factory()->create(['cost' => 14.02, 'commission' => 0.00]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item3->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 14.04]);
        $invoiceTrackingNumber = InvoiceTrackingNumber::factory()
            ->create(["tracking_number" => "55556667676567575677", "invoice_id" => null]);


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
                [
                    "itemId" => $item2->id,
                    "quantity" => 3,
                    "price" => 14.05,
                ]
            ],
            "notes" => ''
        ]);


        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Invoice $invoice */
        $invoice = Invoice::where(['id' => $jsonResponse['result']['id']])->first();
        // act
        $response = $this->send(self::METHOD_PUT, "/invoice/{$invoice->id}", [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_COMPLETE,
            "trackingNumbers" => [
                $invoiceTrackingNumber->id
            ],
            "buyerId" => $wholesaler->id,
            "dueDate" => Carbon::now()->timestamp,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "quantity" => 5,
                    "price" => 20.01,
                ],
                [
                    "itemId" => $item3->id,
                    "quantity" => 7,
                    "price" => 14.05,
                ]
            ],
            "notes" => ''
        ]);

        $response->assertStatus(200);
        $invoice->refresh();
        $warehouse->refresh();
        $wholesaler->refresh();
        $item1->refresh();
        $item2->refresh();
        $item3->refresh();

        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(12, $invoice->items_quantity);
        $this->assertEquals(198.4, $invoice->total_cost); // 5*20.01 + 7*14.05

        $this->assertEquals(5, $item1->inventory);
        $this->assertEquals(110.05, $item1->total_cost); // 5*22.01
        $this->assertEquals(10, $item2->inventory);
        $this->assertEquals(120.20, $item2->total_cost); // 10 *  12.02 (calculated_cost)
        $this->assertEquals(3, $item3->inventory);
        $this->assertEquals(42.06, $item3->total_cost); // 3 *  14.02

        $this->assertEquals(-198.4, $wholesaler->balance);
    }

    /**
     * Scenario:
     * When the invoice in non-completed status is updated and user is changed during the update
     * we need to check that the balance is not changed for both users
     * because only completed invoices impacts user balance
     */
    public function testUserChangeOnUpdate()
    {
        // arrange data
        // Given admin creates an completed invoice(only completed invoice impacts user balance)
        // that consist couple of items that are strored on the same warehouse
        $admin = User::factory()->admin()->create();

        $wholesaler1 = User::factory()->wholesaler()->create();
        CreditCharge::factory()->credit()->create(['buyer_id' => $wholesaler1->id, 'amount' => 100]);
        $wholesaler2 = User::factory()->wholesaler()->create();
        CreditCharge::factory()->credit()->create(['buyer_id' => $wholesaler2->id, 'amount' => 100]);

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01]);

        $invoiceTrackingNumber = InvoiceTrackingNumber::factory()
            ->create(["tracking_number" => "55556667676567575677", "invoice_id" => null]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/invoice', [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_COMPLETE,
            "trackingNumbers" => [
                $invoiceTrackingNumber->id
            ],
            "buyerId" => $wholesaler1->id,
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

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Invoice $invoice */
        $invoice = Invoice::where(['id' => $jsonResponse['result']['id']])->first();

        $wholesaler1->refresh();
        $this->assertEquals(19.96, $wholesaler1->balance); //100 - 20.01 * 4

        // act
        $response = $this->send(self::METHOD_PUT, "/invoice/{$invoice->id}", [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_SHIPPING,
            "trackingNumbers" => [
                $invoiceTrackingNumber->id
            ],
            "buyerId" => $wholesaler2->id, // changing user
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

        $response->assertStatus(200);
        $wholesaler1->refresh();
        $wholesaler2->refresh();

        $this->assertEquals(100, $wholesaler1->balance); //100
        $this->assertEquals(100, $wholesaler2->balance); //100
    }


    /**
     * Scenario:
     * When the new invoice is created we need to make sure that:
     * 4) Item inventory is recalculated
     * 5) Item total_cost is recalculated
     * 6) User balance is recalculated
     */
    public function testDelete()
    {
        // arrange data
        $wholesaler = User::factory()->wholesaler()->create();
        $admin = User::factory()->admin()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 22.01, 'cost' => 22.02, 'commission' => 0.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item1->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 25.01]);

        $item2 = Item::factory()->create(['calculated_cost' => 12.01, 'cost' => 12.02, 'commission' => 0.01]);
        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 10, 'cost' => 13.05]);

        $invoiceTrackingNumber = InvoiceTrackingNumber::factory()
            ->create(["tracking_number" => "55556667676567575677", "invoice_id" => null]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/invoice', [
            "warehouseId" => $warehouse->id,
            "status" => Invoice::STATUS_COMPLETE,
            "trackingNumbers" => [
                $invoiceTrackingNumber->id
            ],
            "buyerId" => $wholesaler->id,
            "dueDate" => Carbon::now()->timestamp,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "quantity" => 4,
                    "price" => 20.01,
                ],
                [
                    "itemId" => $item2->id,
                    "quantity" => 3,
                    "price" => 10.05,
                ]
            ],
            "notes" => ''
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Invoice $invoice */
        $invoice = Invoice::where(['id' => $jsonResponse['result']['id']])->first();

        $response = $this->send(self::METHOD_DELETE, "/invoice/", ['id' => $invoice->id]);
        $response->assertStatus(204);

        $wholesaler->refresh();
        $warehouse->refresh();
        $item1->refresh();
        $item2->refresh();

        $this->assertDatabaseMissing(Invoice::class, ['id' => $invoice->id]);
        $this->assertDatabaseMissing(InvoiceItem::class, ['item_id' => $item1->id]);
        $this->assertDatabaseMissing(InvoiceItem::class, ['item_id' => $item2->id]);
        $this->assertEquals(10, $item1->inventory);
        $this->assertEquals(220.3, $item1->total_cost); // inventory * (cost+commission)) = 10 * 22.03
        $this->assertEquals(10, $item2->inventory);
        $this->assertEquals(120.3, $item2->total_cost); // inventory * calculated cost = 10 * 12.03

        $this->assertEquals(0, $wholesaler->balance);
    }
}
