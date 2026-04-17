<?php

namespace Tests\Unit\models;

use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use Tests\TestCase;

class ReceiptTest extends TestCase
{
    public function testGetTotalPrice()
    {
        // Scenario: Check that receipt total price is  sum of received_qty*(cost+commission) of each item
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 5,
            'cost' => 10.01,
            'commission' => 0.01
        ]);
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 3,
            'cost' => 20.01,
            'commission' => 0.01
        ]);
        // ACT
        $totalPrice = $receipt->getTotalPrice();
        // ASSERT
        $this->assertSame(110.16, $totalPrice); // 5*(10.01+0.01) + 3*(20.01+0.01)


        // Scenario: Check that can be 0 if cost is null
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 5,
            'cost' => null,
            'commission' => 0.01
        ]);
        // ACT
        $totalPrice = $receipt->getTotalPrice();
        // ASSERT
        $this->assertSame(0.00, $totalPrice);


        // Scenario: Check that can be 0 if cost is 0.00
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 5,
            'cost' => 0.00,
            'commission' => 0.01
        ]);
        // ACT
        $totalPrice = $receipt->getTotalPrice();
        // ASSERT
        $this->assertSame(0.05, $totalPrice);

        // Scenario: Check only receiving receipts affects total price
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_ORDER]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            // in real scenarios received_qty of purchased order receipt should be null,
            // but maybe someone missed to set it to 0 it in the code
            'received_qty' => 5,
            'expected_qty' => 5,
            'cost' => 10.01,
            'commission' => 0.01
        ]);
        // ACT
        $totalPrice = $receipt->getTotalPrice();
        // ASSERT
        $this->assertSame(0.00, $totalPrice);
    }

    public function testGetItemsCount()
    {
        // Scenario: Check each distinct item is counted
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create();
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 5,
            'cost' => 10.01,
            'commission' => 0.01
        ]);
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 3,
            'cost' => 20.01,
            'commission' => 0.01
        ]);
        // ACT
        $itemsCount = $receipt->getItemsCount();
        // ASSERT
        $this->assertSame(2, $itemsCount);


        // Scenario: Check if no items
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create();
        // ACT
        $itemsCount = $receipt->getItemsCount();
        // ASSERT
        $this->assertSame(0, $itemsCount);
    }

    public function testReceivedItemsQuantity()
    {
        // Scenario: Check received items quantity is the sum of RECEIVING receipt items quantites
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 5,
            'cost' => 10.01,
            'commission' => 0.01
        ]);
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            'received_qty' => 3,
            'cost' => 20.01,
            'commission' => 0.01
        ]);
        // ACT
        $total = $receipt->getReceivedItemsQuantity();
        // ASSERT
        $this->assertSame(8, $total);


        // Scenario: Check that can be 0 no receipt items
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING]
        );
        // ACT
        $total = $receipt->getReceivedItemsQuantity();
        // ASSERT
        $this->assertSame(0, $total);


        // Scenario: Check only receiving receipts affects total
        // Arrange
        /** @var Receipt $receipt */
        $receipt = Receipt::factory()->create(
            ['receipt_type' => Receipt::RECEIPT_TYPE_ORDER]
        );
        ReceiptItem::factory()->create([
            'receipt_id' => $receipt->id,
            // in real scenarios received_qty of purchased order receipt should be null,
            // but maybe someone missed to set it to 0 it in the code
            'received_qty' => 5,
            'expected_qty' => 5,
            'cost' => 10.01,
            'commission' => 0.01
        ]);
        // ACT
        $total = $receipt->getReceivedItemsQuantity();
        // ASSERT
        $this->assertSame(0, $total);
    }
}
