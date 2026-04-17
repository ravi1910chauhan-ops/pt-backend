<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Payment\Payment;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class TotalPaymentTest extends ApiTestCase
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
        return '/payment/total';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
    }

    public function testListSuccess()
    {
        $this->initUser();
        Payment::factory(['amount' => 900])->create();
        Payment::factory(['amount' => 300])->create();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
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
