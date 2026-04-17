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

class UpdateWarehouseTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $warehouseId;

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
        return '/warehouse/'.$this->warehouseId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->warehouseId = $warehouse->id;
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
        /** @var User $user */
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $warehouse = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $this->warehouseId = $warehouse->id;
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        /** @var User $user */
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationId') as $data) {
            $this->warehouseId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
        }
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
