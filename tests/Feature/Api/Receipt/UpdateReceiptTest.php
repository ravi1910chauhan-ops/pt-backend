<?php

namespace Tests\Feature\Api\Receipt;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateReceiptTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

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
        return '/receipt/'.$this->receiptId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $receipt = Receipt::factory()->create();
        $this->loginUser($user);
        $this->receiptId = $receipt->id;
        $this->send('GET', '/serial');
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }

            //Check that receipt_id was added to serials
            $items = $data['request']['items'];
            $serials = $items[0]['serials'];
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $receiptId = $responseResult['result']['id'];
            $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[0], 'receipt_id' => $receiptId]);
            $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[1], 'receipt_id' => $receiptId]);
            $this->assertDatabaseHas('serial_histories', ['serial_id' => $serials[2], 'receipt_id' => $receiptId]);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);
        $this->receiptId = $receipt->id;

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /**
     * I want to check that receiver can add, update, delete receipt items with serials from receipt
     */
    public function testReceiptItemsProcessing()
    {
        $buyer = User::factory()->buyer()->create();
        $receiver = User::factory()->receiver()->create();

        $warehouse = Warehouse::factory()->create();
        $item1 = Item::factory()->create();
        $item2 = Item::factory()->create();
        $serial1 = Serial::factory()->create(['is_used' => 0, 'item_id' => $item1->id]);
        SerialHistory::factory()->create(['serial_id' => $serial1->id, 'receipt_id' => null, 'invoice_id' => null]);
        $serial2 = Serial::factory()->create(['is_used' => 0, 'item_id' => $item2->id]);
        SerialHistory::factory()->create(['serial_id' => $serial2->id, 'receipt_id' => null, 'invoice_id' => null]);
        $serial3 = Serial::factory()->create(['is_used' => 0, 'item_id' => $item1->id]);
        SerialHistory::factory()->create(['serial_id' => $serial3->id, 'receipt_id' => null, 'invoice_id' => null]);


        // act
        $this->loginUser($receiver);

        $response = $this->send(self::METHOD_POST, '/receipt', [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                    "serials" => [$serial1->id]
                ],
                [
                    "itemId" => $item2->id,
                    "receivedQuantity" => 3,
                    "cost" => 14.05,
                    "commission" => 0.04,
                    "serials" => [$serial2->id]
                ],
            ],
            "notes" => ""
        ]);
        // assert
        $response->assertStatus(201);


        $json = $response->json();
        /** @var Receipt $receipt */
        $receipt = Receipt::where(['id' => $json['result']['id']])->first();

        $response = $this->send(self::METHOD_PUT, "/receipt/{$receipt->id}", [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_DROP_OFF,
            "overrideNoTracking" => true,
            "trackingNumbers" => [
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $buyer->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item1->id,
                    "receivedQuantity" => 4,
                    "cost" => 22.02,
                    "commission" => 0.04,
                    "serials" => [$serial1->id, $serial3->id]
                ],
            ],
            "notes" => ""
        ]);
        // assert
        $response->assertStatus(200);

        $response->assertJsonPath('result.items.0.id', $item1->id);
        $response->assertJsonPath('result.items.0.sku', $item1->sku);
        $response->assertJsonPath('result.items.0.serials.0.serial', $serial1->serial);
        $response->assertJsonPath('result.items.0.serials.0.serialId', $serial1->id);
        $response->assertJsonPath('result.items.0.serials.1.serial', $serial3->serial);
        $response->assertJsonPath('result.items.0.serials.1.serialId', $serial3->id);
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
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->receiptId = $receipt->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->receiptId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
