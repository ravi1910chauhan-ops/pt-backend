<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Facades\Hash;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class RewardsTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/payment/balance';
    }

    public function init()
    {
        //Create new user
        $this->buyer = User::factory(['email' => 'test@nosend.net',
            'password' => Hash::make('Password_0'),
            'role_id' => 3,
            'email_verified_at' => time()])->create();
        UserProfile::factory([
            'user_id' => $this->buyer->id])->create();

        $this->warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test_reward',
                'status' => Warehouse::STATUS_ENABLED
            ]
        )->create();

        $this->item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();
    }
    /** @test */
    //Check case "DO NOT add a reward to the Buyer for tracking numbers added NOT by him/her"
    public function testBalanceSuccess()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $this->init();

        //create 1st TN as admin and 2nd as a buyer
        $tracking1 = TrackingNumber::factory()->create([
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => false]);
        $tracking2 = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking1->id,
                $tracking2->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //Check Rewards. CASE 1
    //As a buyer add TN to the List of the tracking numbers
    //As admin/manager/receiver create Receipt with this TN (Status = Verifyed)
    //Buyer gets the reward
    //As a buyer delete this TN from the list
    //Result: Reward is cancelled for this buyer
    public function testRewardCase1Success()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);

        $this->init();

        //create TN as a buyer
        $tracking = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Delete TN from the list
        $response = $this->send('DELETE', '/tracking-number', ['id' => $tracking->id]);

        //check buyer balance after TN was deleted
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400,
            "rewards" => 0,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //Check Rewards. CASE 2
    //As a buyer add TN to the List of the tracking numbers
    //As admin/manager/receiver create Receipt with this TN (Status = Verifyed)
    //Buyer gets the reward
    //Admin/maneger edit this Receipt (Receipt status = Unverifyed)
    public function testRewardCase2Success()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);

        $this->init();

        //create TN as a buyer
        $tracking = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Change status receipt to unverified
        $this->loginUser($admin);
        $response = $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            "active" => true,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $tracking->id
            ],
            'status' => 2,
            "buyerId" => $this->buyer->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt status was changed
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //3. Check Rewards. CASE 3
    //As a buyer add TN to the List of the tracking numbers
    //As admin/manager/receiver create Receipt with this TN (Status = Verifyed)
    //Buyer gets the reward
    //Admin/maneger edit this Receipt (Delete TN from the receipt)
    //Result: Reward is cancelled
    public function testRewardCase3Success()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);

        $this->init();

        //create TN as a buyer
        $tracking = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Change receipt (delete TN from the receipt)
        $this->loginUser($admin);
        $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            "active" => true,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'status' => 1,
            "buyerId" => $this->buyer->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt status was changed
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400,
            "rewards" => 0,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //4. Check Rewards. CASE 4
    //As a buyer add TN to the List of the tracking numbers
    //As admin/manager/receiver create Receipt with this TN (Status = Verifyed)
    //Buyer gets the reward
    //Admin/manager edit this Receipt (Assign another buyer to the receipt)
    //Result: Reward still added to the buter's balance
    // (acording to the CR - BT-2512 - Buyer validation in relation to added tracking numbers)
    public function testRewardCase4Success()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);

        $this->init();

        //create TN as a buyer
        $tracking = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Change receipt (assign another buyer)
        $this->loginUser($admin);
        $userNew = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            "active" => true,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $tracking->id
            ],
            'status' => 1,
            "buyerId" => $userNew->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt was changed
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0.05,
            "rewards" => 0.05,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //5. Check Rewards. CASE 5
    //As admin/manager/receiver create Receipt without TN
    //Admin/maneger edit this Receipt (add one or more TN)
    //Result: All buyers who have TN from this Recept in List of the TN get rewards.
    public function testRewardCase5Success()
    {
        $this->seed(DatabaseSeeder::class);
        $this->init();

        //Create new user 2
        $buyer2 = User::factory(['email' => 'testBuyer@nosend.net',
            'password' => Hash::make('Password_0'),
            'role_id' => 3,
            'email_verified_at' => time()])->create();
        UserProfile::factory([
            'user_id' => $buyer2->id])->create();

        //create TN as a buyer1
        $tracking1 = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //create TN as a buyer2
        $tracking2 = TrackingNumber::factory()->create([
            'created_by' => $buyer2->id,
            'buyer_id' => $buyer2->id,
            'created_by_buyer' => true]);

        //check buyer1 balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //check buyer2 balance before receipt was created
        $this->loginUser($buyer2);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => true,
            "trackingNumbers" => [],
            "overrideNoBuyer" => false,
            "buyerId" => $this->buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //Change receipt (assign another buyer)
        $this->loginUser($admin);
        $userNew = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            "active" => true,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $tracking1->id,
                $tracking2->id
            ],
            'status' => 1,
            "buyerId" => $this->buyer->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        //check buyer 1 balance after receipt was changed
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //check buyer 2 balance after receipt was changed
        $this->loginUser($buyer2);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    //6. Check Reqards. Case 6
    //As an admin/manager create verified receipt
    //As a buyer create TN
    //As an admin/manager edit receipt and add this to TN
    //Result: Buyer gets reward
    public function testRewardCase6Success()
    {
        $this->seed(DatabaseSeeder::class);

        $this->init();

        //create TN as a buyer
        $tracking = TrackingNumber::factory()->create([
            'created_by' => $this->buyer->id,
            'buyer_id' => $this->buyer->id,
            'created_by_buyer' => true]);

        //check buyer balance before receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 0,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send( 'POST', '/receiving', [
            'active' => true,
            'void' => false,
            'deliveryMethod' => 1,
            "buyerId" => $this->buyer->id,
            'receiptType' => 2,
            'status' => 1,
            'warehouseId' => $this->warehouse->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //check buyer balance after receipt was created
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400,
            "rewards" => 0,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Change receipt (assign another buyer)
        $this->loginUser($admin);
        $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            "active" => true,
            "warehouseId" => $this->warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [
                $tracking->id
            ],
            'status' => 1,
            "buyerId" => $this->buyer->id,
            "items" => [
                [
                    "itemId" => $this->item->id,
                    "receivedQuantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            'receiptType' => 2,
            "notes" => "test notes"
        ]);

        //check buyer balance after receipt was changed
        $this->loginUser($this->buyer);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 400.05,
            "rewards" => 0.05,
            "receipts" => 400,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }
}

