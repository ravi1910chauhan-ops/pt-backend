<?php

namespace Tests\Unit\models;

use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    public function testGetTotalPrice()
    {
        // Scenario: Check that invoice total price is  sum of quantity*price of each item
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 5,
            'price' => 10.01,
        ]);
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 3,
            'price' => 20.01,
        ]);
        // ACT
        $totalPrice = $invoice->getTotalPrice();
        // ASSERT
        $this->assertSame(110.08, $totalPrice); // 5*(10.01) + 3*(20.01)


        // Scenario: Check that can be 0 if price is null
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 5,
            'price' => null,
        ]);
        // ACT
        $totalPrice = $invoice->getTotalPrice();
        // ASSERT
        $this->assertSame(0.00, $totalPrice);


        // Scenario: Check that can be 0 if price is 0.00
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 5,
            'price' => 0.00,
        ]);
        // ACT
        $totalPrice = $invoice->getTotalPrice();
        // ASSERT
        $this->assertSame(0.00, $totalPrice);

        // Scenario: Check that can be 0 if quantity is 0
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 0,
            'price' => 10,
        ]);
        // ACT
        $totalPrice = $invoice->getTotalPrice();
        // ASSERT
        $this->assertSame(0.00, $totalPrice);
    }

    public function testGetItemsCount()
    {
        // Scenario: Check each distinct item is counted
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 5,
            'price' => 10.01,
        ]);
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 3,
            'price' => 20.01,
        ]);
        // ACT
        $itemsCount = $invoice->getItemsCount();
        // ASSERT
        $this->assertSame(2, $itemsCount);


        // Scenario: Check if no items
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        // ACT
        $itemsCount = $invoice->getItemsCount();
        // ASSERT
        $this->assertSame(0, $itemsCount);
    }

    public function testItemsQuantity()
    {
        // Scenario: Check items quantity is the sum invoice items quantities
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 5,
        ]);
        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 3,
        ]);
        // ACT
        $total = $invoice->getItemsQuantity();
        // ASSERT
        $this->assertSame(8, $total);


        // Scenario: Check that can be 0 if cost is null
        // Arrange
        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create();
        // ACT
        $total = $invoice->getItemsQuantity();
        // ASSERT
        $this->assertSame(0, $total);
    }
}
