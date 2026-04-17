<?php

namespace Feature\Api\Calculations;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Payment\Payment;
use Illuminate\Support\Carbon;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

/**
 * For test cases please visit
 * https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/4179951617/BMI+Inventory+Calculated+cost+and+Balance+Update
 */
class PaymentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * Scenario:
     * When the new payment is created we need to make sure that:
     * 1) User balance is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent) of this user is recalculated
     *
     * Given buyer creates a payment
     */
    public function testCreate()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);

        // act
        $this->loginUser($buyer);
        $response = $this->send(self::METHOD_POST, '/payment', [
            'type' => Payment::TYPE_ECHECK,
            'amount' => 30.05,
            "echeckEmail" => $buyer->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Payment $payment */
        $payment1 = Payment::where(['id' => $jsonResponse['result']['id']])->first();

        $this->assertEquals(69.95, $payment1->historical_balance);
        $this->assertEquals(69.95, $payment1->user->balance);

        // act second time and  check that for the first payment historical balance was recalculated
        $response = $this->send(self::METHOD_POST, '/payment', [
            'type' => Payment::TYPE_ECHECK,
            'amount' => 25.55,
            "echeckEmail" => $buyer->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Payment $payment */
        $payment2 = Payment::where(['id' => $jsonResponse['result']['id']])->first();
        $payment1->refresh();

        $this->assertEquals(69.95, $payment1->historical_balance);
        $this->assertEquals(44.4, $payment2->historical_balance);
        $this->assertEquals(44.4, $payment2->user->balance);
    }

    /**
     * Scenario:
     * When the new payment is created we need to make sure that:
     * 1) User balance is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent) of this user is recalculated
     *
     * Given admin creates a payment for a buyer
     */
    public function testCreateByAdmin()
    {
        // arrange data
        $buyer = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, '/payment', [
            'isCreate' => true,
            'type' => Payment::TYPE_ECHECK,
            'userId' => $buyer->id,
            'status' =>  Payment::STATUS_REQUESTED,
            'amount' => 30.05,
            "echeckEmail" => $buyer->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(201);
        $jsonResponse = $response->json();
        /** @var Payment $payment */
        $payment1 = Payment::where(['id' => $jsonResponse['result']['id']])->first();

        $this->assertEquals(69.95, $payment1->historical_balance);
        $this->assertEquals(69.95, $payment1->user->balance);
    }

    /**
     * Scenario:
     * When the new payment is updated we need to make sure that:
     * 1) User balance is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent) of this user is recalculated
     */
    public function testUpdate()
    {
        // Create buyer and add positive balance via creditCharge.
        // Add three payments with different dates that goes one after another.
        // Change the amount of the oldest(first) payment.
        // Historical balance for other non sent and non-void payments of this user should be recalculated

        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        $creditCharge = CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);
        $payment1 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 25.00,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(5)->timestamp
        ]);
        // create payment in sent status in order to check that for it historical balance will not be recalculated
        $payment2 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_SENT,
            'amount' => 30.00,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            'historical_balance' => 45.00,
            "created_at" => Carbon::now()->subDays(4)->timestamp
        ]);
        $payment3 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 26.00,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(3)->timestamp
        ]);


        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/payment/{$payment1->id}", [
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'userId' => $buyer->id,
            'amount' => 35.00,
            "echeckEmail" => $buyer->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(200);
        $payment1->refresh();
        $payment2->refresh();
        $payment3->refresh();
        $buyer->refresh();

        $this->assertEquals(35.00, $payment1->historical_balance);
        $this->assertEquals(45.00, $payment2->historical_balance);
        $this->assertEquals(9.00, $payment3->historical_balance);
        $this->assertEquals(9.00, $buyer->balance);
    }

    /**
     * Scenario:
     * When the payment status is changed to void we need to make sure that:
     * 1) User balance is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent) of this user is recalculated
     */
    public function testChangeStatusToVoid()
    {
        // Create buyer and add positive balance via creditCharge.
        // Add two payments. Update one of the payments and make it void.
        // User balance and historical balance should increase on the amount of the void payment.

        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        $creditCharge = CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);
        $payment1 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 25.01,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            'historical_balance' => 64.99,
            "created_at" => Carbon::now()->subDays(4)->timestamp
        ]);
        $payment2 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 50.55,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(3)->timestamp
        ]);


        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PATCH, "/payment/{$payment1->id}", [
            'status' => Payment::STATUS_VOID,
        ]);

        // assert
        $response->assertStatus(200);
        $payment1->refresh();
        $payment2->refresh();
        $buyer->refresh();


        $this->assertEquals(49.45, $payment2->historical_balance);
        $this->assertEquals(64.99, $payment1->historical_balance);
        $this->assertEquals(49.45, $buyer->balance);
    }

    /**
     * Scenario:
     * When Payment status is bulk changed  we need to make sure that:
     * 1) User balance (for each distinct user of selected payments) is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent)
     * of each distinct user of selected payments is recalculated
     */
    public function testBulkChangeStatusToVoid()
    {
        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        $creditCharge = CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);
        $payment1 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 25.01,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            'historical_balance' => 74.99,
            "created_at" => Carbon::now()->subDays(4)->timestamp
        ]);
        $payment2 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 50.55,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(3)->timestamp
        ]);

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_POST, "/payment/bulk", [
            'ids' => [$payment1->id],
            'status' => Payment::STATUS_VOID,
        ]);

        // assert
        $response->assertStatus(204);
        $payment1->refresh();
        $payment2->refresh();
        $buyer->refresh();

        // check that historical balance and buyer balance was recalculated
        $this->assertEquals(49.45, $payment2->historical_balance); // 100 - 50.55
        $this->assertEquals(74.99, $payment1->historical_balance); // stays the same as in arranced data
        $this->assertEquals(49.45, $buyer->balance); // 100 - 50.55
    }


    /**
     * Scenario:
     * When the user in the payment is changed to another one we need to make sure that
     *  1) User1 balance is recalculated
     *  2) Historical balance for all payments (not in statuses void and sent) for user 1 is recalculated
     *  3) User2 balance is recalculated
     *  4) Historical balance for all payments (not in statuses void and sent) for user 2 is recalculated
     */
    public function testUpdateChangeUser()
    {
        // arrange data
        // add two buyers and give some credit to it in order payment operation to be allowed
        $buyer1 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['amount' => 500, 'buyer_id' => $buyer1->id]);
        $buyer2 = User::factory()->buyer()->create();
        CreditCharge::factory()->credit()->create(['amount' => 500, 'buyer_id' => $buyer2->id]);

        // Create two payments for one user and one payment to another user
        // then we will change a user in one payment via payment update request and see how the balances were changed
        $payment1 = Payment::factory()->create([
            'amount' => 100.12,
            'user_id' => $buyer1->id,
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            "created_at" => Carbon::now()->subDays(3)->timestamp
        ]);
        $payment2 = Payment::factory()->create([
            'amount' => 200.34,
            'user_id' => $buyer1->id,
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            "created_at" => Carbon::now()->subDays(2)->timestamp
        ]);
        $payment3 = Payment::factory()->create([
            'amount' => 25.22,
            'type' => Payment::TYPE_ECHECK,
            'user_id' => $buyer2->id,
            'status' => Payment::STATUS_REQUESTED,
            "created_at" => Carbon::now()->subDays(1)->timestamp
        ]);

        $admin = User::factory()->admin()->create();

        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_PUT, "/payment/{$payment2->id}", [
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'userId' => $buyer2->id,
            'amount' => 200.34,
            "echeckEmail" => $buyer1->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(200);
        // refresh objects since they were updated in the request
        $buyer1->refresh();
        $buyer2->refresh();
        $payment1->refresh();
        $payment2->refresh();
        $payment3->refresh();

        // check user balances are recalculated
        $this->assertEquals(399.88, $buyer1->balance); // 500 - 100.12
        $this->assertEquals(274.44, $buyer2->balance); // 500 - 225.56

        // check historical balances in the payments recalculated
        $this->assertEquals(399.88, $payment1->historical_balance);
        $this->assertEquals(299.66, $payment2->historical_balance); // 500 - 200.34
        $this->assertEquals(274.44, $payment3->historical_balance); // 299.66 - 25.22
    }


    /**
     * Scenario:
     * When the payment is deleted we need to make sure that:
     * 1) User balance is recalculated
     * 2) Historical balance for all payments (not in statuses void and sent) of this user is recalculated
     */
    public function testDelete()
    {
        // Create buyer and add positive balance via creditCharge.
        // Add two payments. Delete one of the payments.
        // User balance and historical balance should increase on the amount of the deleted payment.

        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        // Create credit charge to emulate that buyer has enough
        // amount of money to create a payment operation
        $creditCharge = CreditCharge::factory()
            ->create(['type' => CreditCharge::TYPE_CREDIT, 'amount' => 100, 'buyer_id' => $buyer->id]);
        $payment1 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 25.01,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(4)->timestamp
        ]);
        $payment2 = Payment::factory()->create([
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 50.55,
            'user_id' => $buyer->id,
            "echeck_email" => $buyer->email,
            "payto_fullname" => "Darren surname_2406",
            "created_at" => Carbon::now()->subDays(3)->timestamp
        ]);


        // act
        $this->loginUser($admin);
        $response = $this->send(self::METHOD_DELETE, "/payment/{$payment1->id}", [
            'type' => Payment::TYPE_ECHECK,
            'status' => Payment::STATUS_REQUESTED,
            'userId' => $buyer->id,
            'amount' => 35.01,
            "echeckEmail" => $buyer->email,
            "payToFullName" => "Darren surname_2406",
        ]);

        // assert
        $response->assertStatus(204);
        $payment2->refresh();
        $buyer->refresh();

        $this->assertEquals(49.45, $payment2->historical_balance);
        $this->assertEquals(49.45, $buyer->balance);
    }
}
