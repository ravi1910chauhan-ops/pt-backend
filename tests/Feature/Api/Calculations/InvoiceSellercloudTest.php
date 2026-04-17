<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\InvoiceSyncService;
use Illuminate\Support\Facades\Http;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class InvoiceSellercloudTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new completed invoice  is created on sellercloud need to make sure that:
     * 1) invoice is created
     * 2) for items that were attached to it recalculated 'inventory' field
     * 3) for items that were attached to it recalculated 'total_cost' field
     * 4) Balance of the user that was assigned to this invoice is recalculated
     */
    public function testCreate()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $wholesaler = User::factory()->wholesaler()->create(['id' => Config('sellercloud.defaultBuyerId')]);
        $creator = User::factory()->wholesaler()->create(['id' => Config('sellercloud.defaultCreatedByUserId')]);
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '7777777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33
        ]);
        $item2 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33
        ]);


        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/GetOrdersMock.php', 200)
            ->push(require __DIR__ . '/Mock/GetOrderNotesMock.php', 200)
            ->push([], 200)
            ->push(require __DIR__ . '/Mock/GetOrdersCancelledEmptyMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        $invoice = Invoice::first();
        $item1->refresh();
        $item2->refresh();
        $wholesaler->refresh();

        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(30, $invoice->items_quantity);
        $this->assertEquals(5075.5, $invoice->total_cost); //101.11*10 + 203.22*20

        $this->assertEquals(-10, $item1->inventory);
        $this->assertEquals(-103.3, $item1->total_cost);
        $this->assertEquals(-20, $item2->inventory);
        $this->assertEquals(-206.6, $item2->total_cost);

        $this->assertEquals(-5075.5, $wholesaler->balance);
    }

    /**
     * Scenario:
     * When the new completed invoice  is updated on sellercloud need to make sure that:
     * Given we changed quantity of first item '7777777' from 10 to 11. And replaced '777' item with 'sku3' item
     * 1) invoice is update
     * 2) for items that were attached to it recalculated 'inventory' field
     * 3) for items that were detatached from it recalculated 'inventory' field
     * 3) for items that were attached to it recalculated 'total_cost' field
     * 3) for items that were detatached from it recalculated 'total_cost' field
     * 4) Balance of the user that was assigned to this invoice is recalculated
     */
    public function testUpdate()
    {
        // Arrange data
        // use default id because it is set inside the service
        $wholesaler = User::factory()->wholesaler()->create(['id' => Config('sellercloud.defaultBuyerId')]);
        $creator = User::factory()->wholesaler()->create(['id' => Config('sellercloud.defaultCreatedByUserId')]);
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '7777777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33,
        ]);

        $item2 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 11,
            'commission' => 0.22,
        ]);

        InventoryAdjustment::factory()
            ->create(['item_id' => $item2->id, 'warehouse_id' => $warehouse->id, 'quantity' => 3]);
        $item3 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => 'sku3',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 30,
            'commission' => 0.50,
        ]);
        // sync_id should be the same as an id in GetOrdersCancelledMock
        $invoice = Invoice::factory()->create(['sync_id' => 5006583, 'buyer_id' => $wholesaler->id]);
        $invoiceItem1 = InvoiceItem::factory()->create(['invoice_id' => $invoice->id, 'item_id' => $item1->id]);
        $invoiceItem2 = InvoiceItem::factory()->create(['invoice_id' => $invoice->id, 'item_id' => $item2->id]);


        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/GetOrdersUpdateMock.php', 200)
            ->push(require __DIR__ . '/Mock/GetOrderNotesMock.php', 200)
            ->push([], 200)
            ->push(require __DIR__ . '/Mock/GetOrdersCancelledEmptyMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        $invoice = Invoice::first();
        $item1->refresh();
        $item2->refresh();
        $item3->refresh();
        $wholesaler->refresh();

        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(16, $invoice->items_quantity); // 11+5
        $this->assertEquals(1314.71, $invoice->total_cost); //101.11*11 + 40.50*5

        $this->assertEquals(-11, $item1->inventory);
        $this->assertEquals(-113.63, $item1->total_cost); // 10.33*11
        $this->assertEquals(3, $item2->inventory);
        $this->assertEquals(33.66, $item2->total_cost); // 11.22*3

        $this->assertEquals(-5, $item3->inventory);
        $this->assertEquals(-152.5, $item3->total_cost); // 30.50*5

        $this->assertEquals(-1314.71, $wholesaler->balance);
    }

    /**
     * Scenario:
     * When the new invoice  is cancelled on sellercloud need to make sure that:
     * 1) invoice is deleted
     * 2) for items that were attached to it recalculated 'inventory' field
     * 3) for items that were attached to it recalculated 'total_cost' field
     * 4) Balance of the user that was assigned to this invoice is recalculated
     */
    public function testInvoiceCancelled()
    {
        // Arrange data
        $wholesaler = User::factory()->wholesaler()->create(['balance' => 400]);
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '7777777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33,
        ]);
        $item2 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33,
        ]);
        // sync_id should be the same as an id in GetOrdersCancelledMock
        $invoice = Invoice::factory()->create(['sync_id' => 5006583, 'buyer_id' => $wholesaler->id]);
        $invoiceItem1 = InvoiceItem::factory()->create(['invoice_id' => $invoice->id, 'item_id' => $item1->id]);
        $invoiceItem2 = InvoiceItem::factory()->create(['invoice_id' => $invoice->id, 'item_id' => $item2->id]);

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/GetOrdersEmptyMock.php', 200)
            ->push(require __DIR__ . '/Mock/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        $item1->refresh();
        $item2->refresh();
        $wholesaler->refresh();

        $this->assertDatabaseMissing(Invoice::class, ['id' => $invoice->id]); // check invoice is deleted

        $this->assertEquals(0, $item1->inventory);
        $this->assertEquals(0, $item1->total_cost);
        $this->assertEquals(0, $item2->inventory);
        $this->assertEquals(0, $item2->total_cost);
        $this->assertEquals(0, $wholesaler->balance);
    }
}
