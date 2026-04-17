<?php

namespace Tests\Feature\Api\Receiving;

use App\Models\Auth\User;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\ItemTableSeeder;

class SwitchReceivingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private $receivingId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PATCH;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/receiving/' . $this->receivingId . '/switch';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        $this->receivingId = ReceivingTableSeeder::ITEM_1;
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testSwitchSuccess()
    {
        $this->initUser();
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function testSwitchValidation()
    {
        $this->initUser();
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        foreach ($this->getProviderData('validation') as $data) {
            $this->receivingId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), [$data['request']]);
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->receivingId = ReceivingTableSeeder::ITEM_1;
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(401);
        }
    }
}
