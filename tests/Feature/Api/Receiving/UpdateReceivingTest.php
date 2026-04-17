<?php

namespace Tests\Feature\Api\Receiving;

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\SyncStatus;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateReceivingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $receiptId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/receiving/' . $this->receiptId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);
        $this->receiptId = $receipt->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    public function testMarkedSyncedRequiredAfterUpdate()
    {
        $user = User::factory()->admin()->create();
        // ARRANGE
        $warehouse = Warehouse::factory()->create();
        $buyer = User::factory()->buyer()->create();
        $receipt = Receipt::factory()->create([
            'sync_status' => SyncStatus::SUCCEED,
            'receipt_type' => Receipt::RECEIPT_TYPE_RECEIVING,
            'status' => Receipt::STATUS_VERIFIED
        ]);

        // ACT
        $this->loginUser($user);

        // Receipt should be RECEIPT_TYPE_RECEIVING and have STATUS_VERIFIED in order to be synced
        $this->receiptId = $receipt->id;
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
            "notes" => "test2222"
        ]);

        // ASSERT
        $response->assertStatus(200);
        $receipt->refresh();
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $receipt->sync_status);
    }

    /** @test */
    public function testSuccessUpdatePO()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();

        //Create receipt
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);
        $receipt = Receipt::factory([
            'receipt_type' => 1,
            'wpo' => false
        ])->create();
        ReceiptItem::factory([
            'receipt_id' => $receipt->id,
            'item_id' => ItemTableSeeder::ITEM_1,
            'expected_qty' => 10,
            'cost' => 20,
            'received_qty' => 0
        ])->create();

        $this->loginUser($user);
        $this->receiptId = $receipt->id;

        foreach ($this->getProviderData('successPO') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testNotFoundValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        foreach ($this->getProviderData('validationNotFound') as $data) {
            $this->receiptId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testUnprocessableEntityValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);
        $this->receiptId = $receipt->id;
        foreach ($this->getProviderData('validationUnprocessableEntity') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testCheckReward()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $receipt = Receipt::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER]);
        $this->receiptId = $receipt->id;

        //get buyer1 and buyer2 balance before receiving create
        $userBuyer1 = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $userBuyer2 = User::query()->where('id', UsersTableSeeder::USER_BUYER_2)->firstOrFail();
        $balanceResponse1 = $this->send('GET', '/user/' . $userBuyer1->id);
        $balanceResponse2 = $this->send('GET', '/user/' . $userBuyer2->id);
        $balanceBeforeBuyer1 = $balanceResponse1['result']['balance'];
        $balanceBeforeBuyer2 = $balanceResponse2['result']['balance'];

        foreach ($this->getProviderData('checkBuyerReward') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }

        //get buyer1 and buyer2 balance after receiving create
        $balanceResponse3 = $this->send('GET', '/user/' . $userBuyer1->id);
        $balanceResponse4 = $this->send('GET', '/user/' . $userBuyer2->id);
        $balanceAfterBuyer1 = $balanceResponse3['result']['balance'];
        $balanceAfterBuyer2 = $balanceResponse4['result']['balance'];

        //compare balances before and after receiving create
        $this->assertEquals($balanceBeforeBuyer2 + 40, 140);
        $this->assertEquals($balanceBeforeBuyer1 + 0.05, 100.05);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->receiptId = $receipt->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->receiptId = $receipt->id;

        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
