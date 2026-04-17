<?php

namespace Tests\Feature\Api\Warehouse;

use App\Models\Auth\User;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class ViewWarehouseTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $warehouseId;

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
        return '/warehouse/'.$this->warehouseId;
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->loginUser($user);
        $this->warehouseId = $warehouse->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        /** @var User $user */
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->warehouseId = 9999;
        $this->send($this->getMethod(), $this->getUrl())->assertStatus(404);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->warehouseId = 1;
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
        $this->warehouseId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
