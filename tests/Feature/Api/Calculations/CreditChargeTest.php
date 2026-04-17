<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Payment\Payment;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class CreditChargeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new creditCharge is created we need to make sure that:
     * 1) Buyer balance is recalculated
     * 2) Buyer historical balance is recalculated
     */
    public function testCreateCredit()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();
        // add payment to check historical balance is recalculated
        $payment = Payment::factory()
            ->create(['amount' => 20.01, 'user_id' => $buyer->id, 'status' => Payment::STATUS_REQUESTED]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/credits-and-charges', [
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 200.35,
            'buyerId' => $buyer->id,
            'notes' => 'some notes'
        ]);
        // assert
        $response->assertStatus(201);
        $buyer->refresh();
        $payment->refresh();

        $this->assertEquals(180.34, $buyer->balance); // 200.35 - 20.01
        $this->assertEquals(180.34, $payment->historical_balance);
    }

    /**
     * Scenario:
     * When the new creditCharge is created we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated
     */
    public function testCreateCharge()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();
        // add payment to check historical balance is recalculated
        $payment = Payment::factory()
            ->create(['amount' => 20.01, 'user_id' => $buyer->id, 'status' => Payment::STATUS_REQUESTED]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/credits-and-charges', [
            'type' => CreditCharge::TYPE_CHARGE,
            'amount' => 200.35,
            'buyerId' => $buyer->id,
            'notes' => 'some notes'
        ]);
        // assert
        $response->assertStatus(201);
        $buyer->refresh();
        $payment->refresh();

        $this->assertEquals(-220.36, $buyer->balance); // -200.35 - 20.01
        $this->assertEquals(-220.36, $payment->historical_balance); // -200.35 - 20.01
    }

    /**
     * Scenario:
     * When the creditCharge is updated we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated
     * // add payment to check historical balance is recalculated
     */
    public function testUpdateAmountCredit()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);
        $payment = Payment::factory()
            ->create(['amount' => 20.01, 'user_id' => $buyer->id, 'status' => Payment::STATUS_REQUESTED]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/credits-and-charges/{$credit->id}", [
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 200.35,
            'buyerId' => $buyer->id,
            'notes' => 'some text'
        ]);
        // assert
        $response->assertStatus(200);
        $buyer->refresh();
        $payment->refresh();

        $this->assertEquals(130.00, $buyer->balance); // 200.35 - 50.34 - 20.01
        $this->assertEquals(130.00, $payment->historical_balance); // 200.35 - 50.34 - 20.01
    }

    /**
     * Scenario:
     * When the creditCharge is updated we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated (but we check it in the former tests)
     */
    public function testUpdateAmountCharge()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/credits-and-charges/{$charge->id}", [
            'type' => CreditCharge::TYPE_CHARGE,
            'amount' => 40.08,
            'buyerId' => $buyer->id,
            'notes' => 'some text'
        ]);
        // assert
        $response->assertStatus(200);
        $buyer->refresh();

        $this->assertEquals(60.04, $buyer->balance);
    }

    /**
     * Scenario:
     * When the creditCharge type field is updated we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated (but we check it in the former tests)
     */
    public function testUpdateTypeFromChargeToCredit()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/credits-and-charges/{$charge->id}", [
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 50.34,
            'buyerId' => $buyer->id,
            'notes' => 'some text'
        ]);
        // assert
        $response->assertStatus(200);
        $buyer->refresh();

        $this->assertEquals(150.46, $buyer->balance);
    }

    /**
     * Scenario:
     * When the creditCharge type field is updated we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated (but we check it in the former tests)
     */
    public function testUpdateTypeFromCreditToCharge()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/credits-and-charges/{$credit->id}", [
            'type' => CreditCharge::TYPE_CHARGE,
            'amount' => 100.12,
            'buyerId' => $buyer->id,
            'notes' => 'some text'
        ]);
        // assert
        $response->assertStatus(200);
        $buyer->refresh();

        $this->assertEquals(-150.46, $buyer->balance);
    }

    /**
     * Scenario:
     * When in the creditCharge buyer is changed we need to make sure that:
     *  1) Buyer1 balance is recalculated
     *  1) Buyer2 balance is recalculated
     */
    public function testUpdateChangeUser()
    {
        // arrange data
        $buyer1 = User::factory()->buyer()->create();
        $buyer2 = User::factory()->buyer()->create();
        $credit1 = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer1->id]);
        $credit2 = CreditCharge::factory()->credit()->create(['amount' => 200.34, 'buyer_id' => $buyer2->id]);
        $credit3 = CreditCharge::factory()->credit()->create(['amount' => 10.22, 'buyer_id' => $buyer2->id]);
        $admin = User::factory()->admin()->create();

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/credits-and-charges/{$credit2->id}", [
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 200.34,
            'buyerId' => $buyer1->id,
            'notes' => 'some text'
        ]);

        // assert
        $response->assertStatus(200);
        $buyer1->refresh();
        $buyer2->refresh();

        $this->assertEquals(10.22, $buyer2->balance);
        $this->assertEquals(300.46, $buyer1->balance);
    }

    /**
     * Scenario:
     * When the creditCharge is deleted we need to make sure that:
     * 1) Buyer balance is recalculated
     * 2) Buyer historical balance is recalculated
     */
    public function testCreditDelete()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);
        // add payment to check historical balance is recalculated
        $payment = Payment::factory()
            ->create(['amount' => 20.01, 'user_id' => $buyer->id, 'status' => Payment::STATUS_REQUESTED]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_DELETE, "/credits-and-charges", [
            'id' => $credit->id,
        ]);
        // assert
        $response->assertStatus(204);
        $buyer->refresh();
        $payment->refresh();

        $this->assertEquals(-70.35, $buyer->balance); // -50.34-20.01
        $this->assertEquals(-70.35, $payment->historical_balance); // -50.34-20.01
    }

    /**
     * Scenario:
     * When the creditCharge is deleted we need to make sure that:
     *  1) Buyer balance is recalculated
     *  2) Buyer historical balance is recalculated
     */
    public function testChargeDelete()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $credit = CreditCharge::factory()->credit()->create(['amount' => 100.12, 'buyer_id' => $buyer->id]);
        $charge = CreditCharge::factory()->charge()->create(['amount' => 50.34, 'buyer_id' => $buyer->id]);
        $payment = Payment::factory()
            ->create(['amount' => 20.01, 'user_id' => $buyer->id, 'status' => Payment::STATUS_REQUESTED]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_DELETE, "/credits-and-charges", [
            'id' => $charge->id,
        ]);
        // assert
        $response->assertStatus(204);
        $buyer->refresh();
        $payment->refresh();

        $this->assertEquals(80.11, $buyer->balance); // 100.12 - 20.01
        $this->assertEquals(80.11, $payment->historical_balance); // 100.12 - 20.01
    }
}
