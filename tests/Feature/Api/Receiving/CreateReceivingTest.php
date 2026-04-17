<?php

namespace Tests\Feature\Api\Receiving;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\SyncStatus;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CreateReceivingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/receiving';
    }

    /** @test */
    public function testCreateSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(201);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }

            //Check that receipt_id was added to serials
            $items = $data['request']['items'];
            $serials = $items[0]['serials'];
            if ($serials != []) {
                $responseResult = $response->getContent();
                $responseResult = json_decode($responseResult, true);
                $receiptId = $responseResult['result']['id'];
                $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[0], 'receipt_id' => $receiptId]);
                $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[1], 'receipt_id' => $receiptId]);
                $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[2], 'receipt_id' => $receiptId]);
            }
        }
    }

    public function testMarkedSyncedRequiredAfterCreate()
    {
        $user = User::factory()->admin()->create();
        // ARRANGE
        $warehouse = Warehouse::factory()->create();
        $buyer = User::factory()->buyer()->create();

        // ACT
        $this->loginUser($user);

        // Receipt should be RECEIPT_TYPE_RECEIVING and have STATUS_VERIFIED in order to be synced
        $response = $this->send($this->getMethod(), $this->getUrl(), [
            "receiptType" => Receipt::RECEIPT_TYPE_RECEIVING,
            "status" => Receipt::STATUS_VERIFIED,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "trackingNumbers" => [],
            'void' => false,
            'active' => false,
            "buyerId" => $buyer->id,
            "items" => [],
            "notes" => "test1"
        ]);

        // ASSERT
        $response->assertStatus(201);
        $receipt = Receipt::where(["buyer_id" => $buyer->id])->first();
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $receipt->sync_status);
        $this->assertEquals(Receipt::RECEIPT_TYPE_RECEIVING, $receipt->receipt_type);
        $this->assertEquals(Receipt::STATUS_VERIFIED, $receipt->status);
    }

    /** @test */
    public function testCheckReward()
    {
        $this->markTestSkipped('please review');
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //get buyer1 and buyer2 balance before receiving create
        $userBuyer1 = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $userBuyer2 = User::query()->where('id', UsersTableSeeder::USER_BUYER_2)->firstOrFail();
        $balanceResponse1 = $this->send('GET', '/user/' . $userBuyer1->id);
        $balanceResponse2 = $this->send('GET', '/user/' . $userBuyer2->id);
        $balanceBeforeBuyer1 = $balanceResponse1['result']['balance'];
        $balanceBeforeBuyer2 = $balanceResponse2['result']['balance'];

        $tracking = TrackingNumber::factory()->create([
            'buyer_id' => UsersTableSeeder::USER_BUYER_2,
            'created_by' => UsersTableSeeder::USER_BUYER_2,
            'created_by_buyer' => true
        ]);

        $warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test_reward',
                'status' => Warehouse::STATUS_ENABLED
            ]
        )->create();

        $item = Item::factory(
            [
                'upc' => '',
                'title' => 'New title test reward',
                'sku' => 'New-sku-test-reward',
            ]
        )->create();


        //create receipt
        $response = $this->send('POST', '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $userBuyer1->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item->id,
                    "quantity" => 10,
                    "cost" => 15,
                    "commission" => 25
                ]
            ],
            "notes" => "test notes"
        ]);

        //get buyer1 and buyer2 balance after receiving create
        $balanceResponse3 = $this->send('GET', '/user/' . $userBuyer1->id);
        $balanceResponse4 = $this->send('GET', '/user/' . $userBuyer2->id);
        $balanceAfterBuyer1 = $balanceResponse3['result']['balance'];
        $balanceAfterBuyer2 = $balanceResponse4['result']['balance'];

        //compare balances before and after receiving create
        $this->assertEquals($balanceBeforeBuyer1 + 400, $balanceAfterBuyer1);
        $this->assertEquals($balanceBeforeBuyer2 + 0.05, $balanceAfterBuyer2);
    }

    /** @test */
    public function testUnprocessableEntityValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationUnprocessableEntity') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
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
