<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Image\Image;
use App\Models\Item\Item;
use App\Services\Sellercloud\SyncStatus;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateItemTest extends ApiTestCase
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
        return '/item/' . $this->itemId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->itemId = $item->id;
        Storage::fake('s3');
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        Item::factory([
            'sku' => 'item sku',
            'title' => 'item title',
            'upc' => '111111111111'
        ])->create();

        $this->itemId = $item->id;
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    public function testAfterUpdatingItemIsMarkedtoBeSynced()
    {
        // ARRANGE
        $user = User::factory()->admin()->create();
        $item = Item::factory([
            'sku' => 'item sku',
            'title' => 'item title',
            'upc' => '111111111111',
            'sync' => true,
            'sync_status' => SyncStatus::SUCCEED,
            'sync_images_status' => SyncStatus::SUCCEED
        ])->create();
        $image = Image::factory()->create();
        $this->itemId = $item->id;

        $data = [
            "sku" => "test 123456",
            "title" => "test 123456",
            "cost" => 0.5,
            "doubleVerify" => true,
            "serialRequired" => true,
            "sellercloudSerialRequired" => true,
            "upc" => "123456789012",
            "model" => "string",
            "partNumber" => "string",
            "brand" => "string",
            "asin" => "string",
            "requiredSerialLength" => 10,
            "description" => "string",
            "color" => "string",
            "dimension" => "10.5 - 50.2 - 45.4",
            "weight" => 50,
            "price" => 0.05,
            "commission" => 0.5,
            'boxTypeId' => null,
            "boxQuantity" => 2,
            "boxWeight" => 10,
            'sync' => true,
        ];
        // ACT
        $this->loginUser($user);
        $response = $this->send(
            $this->getMethod(),
            $this->getUrl(),
            $data
        );

        // ASSERT
        $response->assertStatus(200);
        $item = $item->refresh();
        $this->assertEquals(true, $item->sync);
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $item->sync_status);
        $this->assertEquals(SyncStatus::SUCCEED, $item->sync_images_status);

        $data['imageId'] = $image->id;
        $response = $this->send(
            $this->getMethod(),
            $this->getUrl(),
            $data
        );
        // ASSERT
        $response->assertStatus(200);
        $item = $item->refresh();
        $this->assertEquals(true, $item->sync);
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $item->sync_status);
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $item->sync_images_status);
    }

    /** @test */
    public function testValidationNotFound()
    {
        /** @var User $user */
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationId') as $data) {
            $this->itemId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
        }
    }


    /** @test */
    public function testAccessForbidden()
    {
        $this->itemId = 1;
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
