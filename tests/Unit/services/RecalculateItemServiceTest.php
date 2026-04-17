<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Warehouse\Warehouse;
use App\Services\Item\RecalculateItemService;
use Carbon\Carbon;
use Tests\TestCase;

class RecalculateItemServiceTest extends TestCase
{
    /**
     * Inventory of the item is the sum of:
     * Sum Inventory adjustments quantity of the item + Sum received_qty of the Received receipts of the item
     * - Sum of the invoices quantity of the item
     */
    public function testInventoryValue()
    {
        // In this test I will try to check that each component of inventory formula works correctly
        // Arrange
        $item = Item::factory()->create();
        $receipt1 = Receipt::factory()->create(['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]);
        ReceiptItem::factory()
            ->create(['receipt_id' => $receipt1->id, 'received_qty' => 10, 'item_id' => $item->id]);
        $receipt2 = Receipt::factory()->create(['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]);
        ReceiptItem::factory()
            ->create(['receipt_id' => $receipt2->id, 'received_qty' => 5, 'item_id' => $item->id]);

        InventoryAdjustment::factory()->create(['quantity' => 1, 'item_id' => $item->id]);
        InventoryAdjustment::factory()->create(['quantity' => 1, 'item_id' => $item->id]);

        $invoice1 = Invoice::factory()->create();
        InvoiceItem::factory()
            ->create(['invoice_id' => $invoice1->id, 'quantity' => 3, 'item_id' => $item->id]);
        $invoice2 = Invoice::factory()->create();
        InvoiceItem::factory()
            ->create(['invoice_id' => $invoice2->id, 'quantity' => 2, 'item_id' => $item->id]);
        // ACT
        $inventory = (new RecalculateItemService())->inventoryValue($item);
        // ASSERT
        $this->assertEquals(12, $inventory); // (10+5) + (1+1) - (3+2)

        // Check chat only receiving receipts matters
        // Arrange
        $item = Item::factory()->create();
        $receipt1 = Receipt::factory()->create(['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]);
        ReceiptItem::factory()
            ->create(['receipt_id' => $receipt1->id, 'received_qty' => 2, 'item_id' => $item->id]);
        $receipt2 = Receipt::factory()->create(['receipt_type' => Receipt::RECEIPT_TYPE_ORDER]);
        // emulate received_qty is not 0. In reality, it should be 0 for purchased orders
        ReceiptItem::factory()
            ->create(['receipt_id' => $receipt2->id, 'received_qty' => 3, 'item_id' => $item->id]);
        // ACT
        $inventory = (new RecalculateItemService())->inventoryValue($item);
        // ASSERT
        $this->assertEquals(2, $inventory);

        // Check inventory can be negative
        $item = Item::factory()->create();
        InventoryAdjustment::factory()->create(['quantity' => -10, 'item_id' => $item->id]);
        $inventory = (new RecalculateItemService())->inventoryValue($item);
        $this->assertEquals(-10, $inventory);

        // Check zero inventory when there no adjustments, receipts and invoices
        $item = Item::factory()->create();
        $inventory = (new RecalculateItemService())->inventoryValue($item);
        $this->assertEquals(0, $inventory);
    }

    /**
     * TotalCost is Item inventory * Item calculated_cost
     */
    public function testTotalCost()
    {
        $item = Item::factory()->create(['inventory' => 10, 'calculated_cost' => 5.55]);
        $totalCost = (new RecalculateItemService())->getTotalCost($item);
        $this->assertEquals(55.5, $totalCost);

        // Check zero total_cost when no inventory
        $item = Item::factory()->create(['inventory' => 0, 'calculated_cost' => 10.2]);
        $totalCost = (new RecalculateItemService())->getTotalCost($item);
        $this->assertEquals(0, $totalCost);

        // Check zero total_cost when no calculate cost
        $item = Item::factory()->create(['inventory' => 10, 'calculated_cost' => 0]);
        $totalCost = (new RecalculateItemService())->getTotalCost($item);
        $this->assertEquals(0, $totalCost);

        // Check can be negative if inventory is negative
        $item = Item::factory()->create(['inventory' => -10, 'calculated_cost' => 10.11]);
        $totalCost = (new RecalculateItemService())->getTotalCost($item);
        $this->assertEquals(-101.1, $totalCost);
    }

    public function testUpdateCalculatedFields()
    {
        // Check that when no receipts cost and commission is used for calculated price
        // Arrange
        $item = Item::factory()->create([
            'calculated_cost' => 20.11,
            'inventory' => 0,
            'cost' => 10.04,
            'commission' => 0.01
        ]);
        InventoryAdjustment::factory()->create(['quantity' => 5, 'item_id' => $item->id]);
        // ACT
        $item = (new RecalculateItemService())->updateCalculatedFields($item);
        // ASSERT
        $this->assertEquals(10.05, $item->calculated_cost); // (10.04+0.01)
        $this->assertEquals(50.25, $item->total_cost); //

        // Check that when no receipts cost and commission is used for calculated price. but cost can be null
        // Arrange
        $item = Item::factory()->create([
            'calculated_cost' => 20.11,
            'cost' => null,
            'commission' => 0.01
        ]);
        // ACT
        $item = (new RecalculateItemService())->updateCalculatedFields($item);
        // ASSERT
        $this->assertEquals(0.01, $item->calculated_cost); // (0+0.01)
        $this->assertEquals(0, $item->total_cost); //  0 * 0.01


        // Check that when there are receipts calculated_cost is used for total_price
        // Arrange
        $item = Item::factory()->create([
            'calculated_cost' => 20.11,
            'inventory' => 0,
            'cost' => 10.04,
            'commission' => 0.01
        ]);
        $receipt1 = Receipt::factory()->create(['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]);
        ReceiptItem::factory()
            ->create(['receipt_id' => $receipt1->id, 'received_qty' => 5, 'item_id' => $item->id]);
        // ACT
        $item = (new RecalculateItemService())->updateCalculatedFields($item);
        // ASSERT
        $this->assertEquals(20.11, $item->calculated_cost); // 20.11
        $this->assertEquals(100.55, $item->total_cost); // 20.11*5
    }

    /**
     * Initial calculated cost is $item->cost + $item->commission
     */
    public function testInitialCalculatedCost()
    {
        $item = Item::factory()->create(['cost' => 10.2, 'commission' => 0.02]);
        $calculatedCost = (new RecalculateItemService())->initialCalculatedCost($item);
        $this->assertEquals(10.22, $calculatedCost);

        // test when cost is null (commission is not allowed to be null be db column schema)
        $item = Item::factory()->create(['cost' => null, 'commission' => 0.02]);
        $calculatedCost = (new RecalculateItemService())->initialCalculatedCost($item);
        $this->assertEquals(0.02, $calculatedCost);

        // TODO: cost and commission is not allowed to be negative... but db schema do not prevents it
    }

    public function testRecalculateCalculatedCost()
    {
        // Scenario: see example from client https://w3tls.net/aq7NIGb81911e346e31732993e7384600f7ca3.png
        // https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4166713372/2023-10-23+Calculated+cost

        // ARRANGE DATA
        /** @var Warehouse $warehouse */
        $warehouse = Warehouse::factory()->create();
        $user = User::factory(['role_id' => User::ROLE_ADMIN])->create();
        $userBuyer = User::factory(['role_id' => User::ROLE_BUYER])->create();

        /** @var Item $item */
        $item = Item::factory(['cost' => 100, 'commission' => 0])->create();

        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'status' => Receipt::STATUS_VERIFIED,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $userBuyer->id,
            'created_by' => $user->id,
            'created_at' => Carbon::now()->subDays(10)->timestamp
        ])->create();
        $receiptItem = ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item->id,
            'cost' => 100,
            'commission' => 0,
            'received_qty' => 5,
        ])->create();

        /** @var Invoice $invoice */
        $invoice = Invoice::factory([
            'warehouse_id' => $warehouse->id,
            'created_at' => Carbon::now()->subDays(8)->timestamp
        ])->create();
        $invoiceItem = InvoiceItem::factory([
            'invoice_id' => $invoice->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'price' => 150,
        ])->create();

        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'status' => Receipt::STATUS_VERIFIED,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $userBuyer->id,
            'created_by' => $user->id,
            'created_at' => Carbon::now()->subDays(7)->timestamp
        ])->create();
        $receiptItem = ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item->id,
            'cost' => 150,
            'commission' => 0,
            'received_qty' => 3,
        ])->create();

        $invoice = Invoice::factory([
            'warehouse_id' => $warehouse->id,
            'created_at' => Carbon::now()->subDays(6)->timestamp
        ])->create();
        $invoiceItem = InvoiceItem::factory([
            'invoice_id' => $receipt->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'price' => 130,
        ])->create();

        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'status' => Receipt::STATUS_VERIFIED,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $userBuyer->id,
            'created_by' => $user->id,
            'created_at' => Carbon::now()->subDays(5)->timestamp
        ])->create();
        $receiptItem = ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item->id,
            'cost' => 100,
            'commission' => 0,
            'received_qty' => 3,
        ])->create();

        // ACT
        $calculatedCost = (new RecalculateItemService())->recalculateCalculatedCost($item);


        // ASSERT
        // check calculatedCost is correct
        $this->assertEquals(112, $calculatedCost);
    }
}
