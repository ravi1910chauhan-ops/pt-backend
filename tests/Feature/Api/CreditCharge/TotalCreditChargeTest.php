<?php

namespace Tests\Feature\Api\CreditCharge;

use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\DatabaseSeeder;
use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use App\Models\CreditCharge\CreditCharge;

class TotalCreditChargeTest extends ApiTestCase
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
        return '/credits-and-charges/total';
    }

    private function initUser()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->markTestSkipped('please review');
        $this->initUser();
        /** @var CreditCharge $creditCharge */
        $creditCharge = CreditCharge::factory(['amount' => 500, 'type' => 2])->create();
        CreditCharge::factory(['amount' => 900, 'type' => 1])->count(2)->create();
        $this->itemId = $creditCharge->id;
        foreach ($this->getProviderData('successAdmin') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testBuyerViewSuccess()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($user);
        /** @var CreditCharge $creditCharge */
        $creditCharge = CreditCharge::factory(['amount' => 900, 'type' => 1])->create();
        CreditCharge::factory(['amount' => 600, 'type' => 1])->create();
        CreditCharge::factory(['amount' => 1000, 'type' => 2])->create();
        $this->itemId = $creditCharge->id;
        foreach ($this->getProviderData('successBuyer') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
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
