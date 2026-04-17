<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\ItemTableSeeder;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\WarehouseTableSeeder;

class EnableItemTest extends ApiTestCase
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
        return '/item/enable';
    }
    
    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testDisableSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->loginUser(User::where('id', UsersTableSeeder::ADMIN2)->first());
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(204);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(422)->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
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
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
