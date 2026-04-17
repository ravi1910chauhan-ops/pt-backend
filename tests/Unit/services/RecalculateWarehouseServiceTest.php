<?php

namespace Tests\Unit\services;

use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Warehouse\Warehouse;
use App\Services\Warehouse\RecalculateWarehouseService;
use Tests\TestCase;

class RecalculateWarehouseServiceTest extends TestCase
{
    private function prepareData()
    {
        $warehouse1 = Warehouse::factory()->create();
        $item1 = Item::factory()->create(['calculated_cost' => 10.01]);
        $item2 = Item::factory()->create(['calculated_cost' => 20.02]);

        // create inventory adjustments
        InventoryAdjustment::factory()->create([
            'warehouse_id' => $warehouse1,
            'quantity' => 10,
            'item_id' => $item1->id,
        ]);
        InventoryAdjustment::factory()->create([
            'warehouse_id' => $warehouse1,
            'quantity' => 20,
            'item_id' => $item2->id,
        ]);

        // Create receipt (only receiving receipts are taken into calculations)
        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'warehouse_id' => $warehouse1->id,
        ])->create();
        ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item1->id,
            'received_qty' => 5,
        ])->create();

        // Create invoice
        $invoice = Invoice::factory([
            'warehouse_id' => $warehouse1->id,
        ])->create();

        InvoiceItem::factory([
            'invoice_id' => $invoice->id,
            'item_id' => $item2->id,
            'quantity' => 3,
        ])->create();


        return ['warehouse1' => $warehouse1, 'item1' => $item1, 'item2' => $item2];
    }

    public function testUpdateTotalItemsAndTotalCost()
    {
        // Check calculation when invoices, inventory adjustments, and receipts are added
        // ARRANGE DATA
        ['warehouse1' => $warehouse1, 'item1' => $item1, 'item2' => $item2] = $this->prepareData();
        // ACT
        (new RecalculateWarehouseService())->updateTotalItemsAndTotalCost();
        // ASSERT
        $warehouse1->refresh();
        $this->assertEquals(32, $warehouse1->total_items); // 10+5 + 20-3
        $this->assertEquals(490.49, $warehouse1->total_cost); // 10.01*15 + 20.02*17
    }

    public function testTotalCost()
    {
        // Check calculation when invoices, inventory adjustments, and receipts are added
        // ARRANGE DATA
        ['warehouse1' => $warehouse1, 'item1' => $item1, 'item2' => $item2] = $this->prepareData();
        // ACT
        $totalCost = (new RecalculateWarehouseService())->getTotalCost($warehouse1);
        // ASSERT
        $this->assertEquals(490.49, $totalCost); // 10.01*15 + 20.02*17

        // Check that in calculation only receiving receipts matters
        // To check this we create one purchased order receipt and check that totalCost is not changed
        // ARRANGE DATA
        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_ORDER,
            'warehouse_id' => $warehouse1->id,
        ])->create();
        ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item1->id,
            'cost' => 22.04,
            'commission' => 0.02,
            'expected_qty' => 5,
            'received_qty' => 3, // in real scenarios it should be 0, but anyway we should check event in case it filled
        ])->create();
        // ACT
        $totalCost = (new RecalculateWarehouseService())->getTotalCost($warehouse1);
        // ASSERT
        $this->assertEquals(490.49, $totalCost); // 10.01*15 + 20.02*17


        // Check calculation can be negative
        // F.e. if we add inventory adjustments to previous calculations
        // ARRANGE DATA
        InventoryAdjustment::factory()->create([
            'warehouse_id' => $warehouse1,
            'quantity' => -30,
            'item_id' => $item2->id,
        ]);
        // ACT
        $totalCost = (new RecalculateWarehouseService())->getTotalCost($warehouse1);
        // ASSERT
        $this->assertEquals(-110.11, $totalCost); // 10.01*15 + 20.02* -13


        // Check calculation when there are no  invoices, inventory adjustments, and receipts are added
        // ARRANGE DATA
        $warehouse2 = Warehouse::factory()->create();
        // ACT
        $totalCost = (new RecalculateWarehouseService())->getTotalCost($warehouse2);
        // Assert
        $this->assertEquals(0, $totalCost);
    }

    public function testTotalItems()
    {
        // Check calculation when invoices, inventory adjustments, and receipts are added
        // ARRANGE DATA
        ['warehouse1' => $warehouse1, 'item1' => $item1, 'item2' => $item2] = $this->prepareData();
        // ACT
        $totalItems = (new RecalculateWarehouseService())->getTotalItems($warehouse1);
        // ASSERT
        $warehouse1->refresh();
        $this->assertEquals(32, $totalItems); // 10+5 + 20-3


        // check that adding purchase_order receipt does not affect calculation
        // ARRANGE DATA
        $receipt = Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_ORDER,
            'warehouse_id' => $warehouse1->id,
        ])->create();
        ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => $item1->id,
            'cost' => 22.04,
            'commission' => 0.02,
            'expected_qty' => 5,
            'received_qty' => 3, // in real scenarios it should be 0, but anyway we should check event in case it filled
        ])->create();
        // ACT
        $totalItems = (new RecalculateWarehouseService())->getTotalItems($warehouse1);
        // ASSERT
        $this->assertEquals(32, $totalItems); // 10+5 + 20-3


        // Check calculation when there are no  invoices, inventory adjustments, and receipts are added
        // ARRANGE DATA
        $warehouse2 = Warehouse::factory()->create();
        // ACT
        (new RecalculateWarehouseService())->updateTotalItemsAndTotalCost();
        $warehouse2->refresh();
        // Assert
        $this->assertEquals(0, $warehouse2->total_items);
    }
}
