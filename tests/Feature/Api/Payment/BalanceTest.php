<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Payment\Payment;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class BalanceTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public const DEFAULT_PASSWORD = 'Password_0';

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

    /** @test */
    public function testBalanceSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        /** @var User $user */
        $user = User::where('id', UsersTableSeeder::USER_BUYER)->first();
        $this->loginUser($user);
        UserProfile::factory(['user_id' => $user->id])->create();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testBalanceCreditCharges()
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();

        /** @var User $user */
        //Create new user
        $user = User::factory([
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER,
            'email_verified_at' => now(),
            'phone_verified_at' => now()
        ])->create();
        UserProfile::factory([
            'user_id' => $user->id
        ])->create();

        $this->loginUser($user);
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

        // Add credit and charge
        $credit = CreditCharge::factory([
            'buyer_id' => $user->id,
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 1000
        ])->create();

        $charge = CreditCharge::factory([
            'buyer_id' => $user->id,
            'type' => CreditCharge::TYPE_CHARGE,
            'amount' => 2000
        ])->create();

        //Check balance
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => -1000,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 1000,
            "charges" => 2000,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Edit credit and charge
        $this->loginUser($admin);
        $this->send('PUT', '/credits-and-charges/'.$credit->id, [
            'buyerId' => $user->id,
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 50,
            'notes' => 'test'
        ]);

        $this->send('PUT', '/credits-and-charges/'.$charge->id, [
            'buyerId' => $user->id,
            'type' => CreditCharge::TYPE_CHARGE,
            'amount' => 10,
            'notes' => 'test'
        ]);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 40,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 50,
            "charges" => 10,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Delete credit and charge
        $this->loginUser($admin);
        $this->send('DELETE', '/credits-and-charges', ['id' => $credit->id]);

        $this->send('DELETE', '/credits-and-charges', ['id' => $charge->id]);

        //Check balance
        $this->loginUser($user);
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

    /** @test */
    public function testBalancePayments()
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();

        /** @var User $user */
        //Create new user
        $user = User::factory([
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER,
            'email_verified_at' => now(),
            'phone_verified_at' => now()
        ])->create();
        UserProfile::factory([
            'user_id' => $user->id
        ])->create();

        $this->loginUser($user);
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

        // Add credit
        $credit = CreditCharge::factory([
            'buyer_id' => $user->id,
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 1000
        ])->create();

        // Add payment
        $payment = Payment::factory([
            'user_id' => $user->id,
            'type' => Payment::TYPE_ECHECK,
            'amount' => 500,
            'status' => Payment::STATUS_REQUESTED
        ])->create();

        //Check balance
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 500,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 1000,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 500
        ]);

        // Add payment with void status (doesn't affect on balance)
        $paymentVoid = Payment::factory([
            'user_id' => $user->id,
            'type' => Payment::TYPE_ECHECK,
            'amount' => 100,
            'status' => Payment::STATUS_VOID
        ])->create();

        //Check balance
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 500,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 1000,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 500
        ]);

        //Edit payment
        $this->loginUser($admin);
        $this->send('PUT', '/payment/'.$payment->id, [
            'userId' => $user->id,
            'type' => Payment::TYPE_ECHECK,
            'amount' => 200,
            'status' => Payment::STATUS_REQUESTED,
            'payToFullName' => 'test',
            'echeckEmail' => 'test@nosend.net'
        ]);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 800,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 1000,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 200
        ]);

        //Delete payment
        $this->loginUser($admin);
        $this->send('DELETE', '/payment/'.$payment->id);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 1000,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 1000,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);
    }

    /** @test */
    public function testBalanceReceipt()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();

        /** @var User $user */
        //Create new user
        $user = User::factory([
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER,
            'email_verified_at' => now(),
            'phone_verified_at' => now()
        ])->create();
        UserProfile::factory([
            'user_id' => $user->id
        ])->create();

        $this->loginUser($user);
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

        //create receipt
        $this->loginUser($admin);

        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);

        $response = $this->send( 'POST', '/receipt', [
            "step" => 5,
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_4,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [],
            "overrideNoBuyer" => false,
            "buyerId" => $user->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => ItemTableSeeder::ITEM_1,
                    "quantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //Check balance
        $this->loginUser($user);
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

        //Edit receipt
        $this->loginUser($admin);
        $this->send('PUT', '/receiving/'.$responseResult['result']['id'], [
            'active' => true,
            'deliveryMethod' => 1,
            'buyerId' => $user->id,
            'receiptType' => 2,
            'amount' => 200,
            'status' => 1,
            'warehouseId' => WarehouseTableSeeder::WAREHOUSE_4,
            "items" => [
                [
                    "itemId" => ItemTableSeeder::ITEM_1,
                    "quantity" => 20,
                    "cost" => 15,
                    "commission" => 25
                ]
            ]
        ]);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => 800,
            "rewards" => 0,
            "receipts" => 800,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 0,
            "payments" => 0
        ]);

        //Delete receipt
        $this->loginUser($admin);
        $this->send('DELETE', '/receiving/', ['id' => $responseResult['result']['id']]);

        //Check balance
        $this->loginUser($user);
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

    /** @test */
    public function testBalanceInvoice()
    {
        //$this->markTestSkipped('https://teamjiragbk.atlassian.net/browse/BT-5109');
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();

        /** @var User $user */
        //Create new user
        $user = User::factory([
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER,
            'email_verified_at' => now(),
            'phone_verified_at' => now()
        ])->create();
        $user->profile->update(['wholesaler' => true]);

        $this->loginUser($user);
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

        //create invoice
        $this->loginUser($admin);

        //Add adjustment to the warehouse
        InventoryAdjustment::factory([
            'created_by' => $admin->id,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_4,
            'item_id' => ItemTableSeeder::ITEM_1,
            'quantity' => 50])->create();

        $tracking = InvoiceTrackingNumber::factory()->create();

        $response = $this->send( 'POST', '/invoice', [
            "status" => Invoice::STATUS_COMPLETE,
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_4,
            "trackingNumbers" => [$tracking->id],
            "buyerId" => $user->id,
            "items" => [
                [
                    "itemId" => ItemTableSeeder::ITEM_1,
                    "quantity" => 20,
                    "price" => 10
                ]
            ],
            "notes" => "test notes"
        ]);

        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => -200,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 200,
            "payments" => 0
        ]);

        //Edit invoice
        $this->loginUser($admin);
        $this->send('PUT', '/invoice/'.$responseResult['result']['id'], [
            "status" => Invoice::STATUS_COMPLETE,
            "warehouseId" => WarehouseTableSeeder::WAREHOUSE_4,
            "trackingNumbers" => [$tracking->id],
            "buyerId" => $user->id,
            "items" => [
                [
                    "itemId" => ItemTableSeeder::ITEM_1,
                    "quantity" => 10,
                    "price" => 200
                ]
            ],
            "notes" => "test notes"
        ]);

        //Check balance
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment([
            "total" => -2000,
            "rewards" => 0,
            "receipts" => 0,
            "credits" => 0,
            "charges" => 0,
            "invoices" => 2000,
            "payments" => 0
        ]);

        //Delete invoice
        $this->loginUser($admin);
        $this->send('DELETE', '/invoice/', ['id' => $responseResult['result']['id']]);

        //Check balance
        $this->loginUser($user);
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

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_MANAGER,
            UsersTableSeeder::DEFAULT_ADMIN

        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}

