<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;
use App\Services\Balance\UserBalanceService;
use Tests\TestCase;

class UserBalanceServiceTest extends TestCase
{
    public function testGetBalance()
    {
        $user = User::factory()->buyer()->create();
        $warehouse1 = Warehouse::factory()->create();

        // create payment (only not void are taken into calculations)
        Payment::factory()->create(['status'=>Payment::STATUS_SENT, 'amount' => 10.04, 'user_id' => $user->id]);

        // create credit and charge
        CreditCharge::factory()->credit()->create(['amount' => 100.01, 'buyer_id' => $user->id]);
        CreditCharge::factory()->charge()->create(['amount' => 50.01, 'buyer_id' => $user->id]);

        // Create receipt (only receiving verified receipts are taken into calculations)
        Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'status' => Receipt::STATUS_VERIFIED,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user->id,
            'total_cost' => 100.02
        ])->create();

        Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_ORDER,
            'status' => Receipt::STATUS_VERIFIED,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user->id,
            'total_cost' => 100.02
        ])->create();

        Receipt::factory([
            'receipt_type' => Receipt::RECEIPT_TYPE_ORDER,
            'status' => Receipt::STATUS_UNVERIFIED,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user->id,
            'total_cost' => 100.02
        ])->create();

        // Create invoice (only compleate invoces are taken into calculations)
        Invoice::factory([
            'status' => Invoice::STATUS_COMPLETE,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user->id,
            'total_cost' => 30.01
        ])->create();

        // create tracking number and reward


        // 100.02 - 30.01 + 100.01 - 50.01 - 10.04
        $this->assertEquals(109.97, (new UserBalanceService())->getBalance($user));

        // Check that balance can be 0
        $user2 = User::factory()->buyer()->create();
        $this->assertEquals(0, (new UserBalanceService())->getBalance($user2));

        // Check that balance can be negative
        $user3 = User::factory()->buyer()->create();
        CreditCharge::factory()->charge()->create(['amount' => 50.01, 'buyer_id' => $user3->id]);
        $this->assertEquals(-50.01, (new UserBalanceService())->getBalance($user3));
    }

    public function testGetPayments()
    {
        $user = User::factory()->buyer()->create();
        Payment::factory()->create(['user_id' => $user->id, 'amount' => 30.02, 'status' => Payment::STATUS_REQUESTED]);
        Payment::factory()->create(['user_id' => $user->id, 'amount' => 30.03, 'status' => Payment::STATUS_PROCESSING]);
        Payment::factory()->create(['user_id' => $user->id, 'amount' => 30.04, 'status' => Payment::STATUS_SENT]);
        Payment::factory()->create(['user_id' => $user->id, 'amount' => 30.05, 'status' => Payment::STATUS_HOLD]);
        Payment::factory()->create(['user_id' => $user->id, 'amount' => 30.06, 'status' => Payment::STATUS_VOID]);

        // Check that void payments are not taken into account
        // 30.02 + 30.03 + 30.04 + 30.05
        $this->assertEquals(120.14, (new UserBalanceService())->getPayments($user));


        // Check when no payments total is 0
        $user2 = User::factory()->buyer()->create();
        $this->assertEquals(0, (new UserBalanceService())->getPayments($user2));
    }

    public function testGetCredits()
    {
        $user1 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['amount' => 30.01, 'buyer_id' => $user1->id]);
        CreditCharge::factory()->credit()->create(['amount' => 30.02, 'buyer_id' => $user1->id]);

        // Check totalCredits(and check that )
        $this->assertEquals(60.03, (new UserBalanceService())->getCredits($user1));   // 30.01 + 30.02

        // Check that the result is just a sum of amount of credits of the user
        CreditCharge::factory()->charge()->create(['amount' => 20.01, 'buyer_id' => $user1->id]);
        $this->assertEquals(60.03, (new UserBalanceService())->getCredits($user1));   // 30.01 + 30.02

        // Check total when only one credit
        $user2 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['amount' => 30.04, 'buyer_id' => $user2->id]);
        $this->assertEquals(30.04, (new UserBalanceService())->getCredits($user2));   // 30.04


        // Check when no credits total is 0
        $user3 = User::factory()->buyer()->create();
        $this->assertEquals(0, (new UserBalanceService())->getCredits($user3));
    }

    public function testGetCharges()
    {
        $user1 = User::factory()->buyer()->create();
        CreditCharge::factory()->charge()->create(['amount' => 30.01, 'buyer_id' => $user1->id]);
        CreditCharge::factory()->charge()->create(['amount' => 30.02, 'buyer_id' => $user1->id]);

        // Check that the result is just a sum of amount of charges of the user
        $this->assertEquals(60.03, (new UserBalanceService())->getCharges($user1));   // 30.01 + 30.02

        // Check that credits are not taken into account
        CreditCharge::factory()->credit()->create(['amount' => 20.01, 'buyer_id' => $user1->id]);
        $this->assertEquals(60.03, (new UserBalanceService())->getCharges($user1));   // 30.01 + 30.02

        // Check total when only one charge
        $user2 = User::factory()->buyer()->create();
        CreditCharge::factory()->charge()->create(['amount' => 30.04, 'buyer_id' => $user2->id]);
        $this->assertEquals(30.04, (new UserBalanceService())->getCharges($user2));   // 30.04

        // Check when no charges total is 0
        $user3 = User::factory()->buyer()->create();
        $this->assertEquals(0, (new UserBalanceService())->getCharges($user3));
    }


    public function testGetInvoices()
    {
        $user1 = User::factory()->buyer()->create();
        $warehouse1 = Warehouse::factory()->create();
        $item1 = Item::factory()->create();

        $invoice1 = Invoice::factory([
            'status' => Invoice::STATUS_COMPLETE,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user1->id,
        ])->create();

        InvoiceItem::factory([
            'invoice_id' => $invoice1->id,
            'item_id' => $item1->id,
            'quantity' => 4,
            'price' => 10.02,
        ])->create();

        $invoice1 = Invoice::factory([
            'status' => Invoice::STATUS_COMPLETE,
            'warehouse_id' => $warehouse1->id,
            'buyer_id' => $user1->id,
        ])->create();

        InvoiceItem::factory([
            'invoice_id' => $invoice1->id,
            'item_id' => $item1->id,
            'quantity' => 2,
            'price' => 20.02,
        ])->create();
        $this->initCalculations(); // call init calculation to emulate fill invoices total_cost

        // Check result is a sum of invoice total_cost
        // 4*10.02 + 2*20.02 = 40.08+40.04
        $this->assertEquals(80.12, (new UserBalanceService())->getInvoices($user1));


        // Check that only compeated invoices are taken into account
        $user = User::factory()->buyer()->create();
        $warehouse = Warehouse::factory()->create();
        Invoice::factory([
            'status' => Invoice::STATUS_COMPLETE,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $user->id,
            'total_cost' => 10.01
        ])->create();
        Invoice::factory([
            'status' => Invoice::STATUS_SHIPPING,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $user->id,
            'total_cost' => 10.02
        ])->create();
        Invoice::factory([
            'status' => Invoice::STATUS_RESERVED,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $user->id,
            'total_cost' => 10.03
        ])->create();
        Invoice::factory([
            'status' => Invoice::STATUS_SALES_ORDER,
            'warehouse_id' => $warehouse->id,
            'buyer_id' => $user->id,
            'total_cost' => 10.04
        ])->create();
        // 10.01
        $this->assertEquals(10.01, (new UserBalanceService())->getInvoices($user));


        // Check when no charges total is 0
        $user3 = User::factory()->buyer()->create();
        $this->assertEquals(0, (new UserBalanceService())->getInvoices($user3));
    }
}
