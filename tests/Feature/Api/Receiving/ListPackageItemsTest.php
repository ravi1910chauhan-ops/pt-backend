<?php

namespace Tests\Feature\Api\Receiving;

use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use App\Models\Receipt\Receipt;
use Database\Seeders\ItemTableSeeder;

class ListPackageItemsTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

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
        return '/receiving/'.$this->itemId.'/package-items';
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);
        $this->itemId = $receipt->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testNotFoundValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
            $this->itemId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->firstOrFail();
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->loginUser($user);
        $this->itemId = $receipt->id;
        $roles = [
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
        $this->itemId = $receipt->id;

        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }

}
