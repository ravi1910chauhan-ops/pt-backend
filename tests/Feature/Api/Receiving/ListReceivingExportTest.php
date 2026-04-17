<?php

namespace Tests\Feature\Api\Receiving;

use App\Models\Receipt\Receipt;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\ItemTableSeeder;

class ListReceivingExportTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/receiving/export';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest()
    {
        return $this->send($this->getMethod(), $this->getUrl());
    }

    /** @test */
    public function testListSuccess()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest()->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->sendRequest();
        $response->assertStatus(401);
    }
}
