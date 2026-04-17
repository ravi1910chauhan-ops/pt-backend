<?php

namespace Tests\Feature\Api\Tracking;

use App\Models\Auth\User;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\ItemTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class UpdateTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $trackingNumberId;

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
        return '/tracking-number/'.$this->trackingNumberId;
    }

    public function init()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        $tracking = TrackingNumber::factory(['created_by' => UsersTableSeeder::USER_BUYER])->create();
        $this->admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->trackingNumberId = $tracking->id;
    }

    public function success($user, $provider)
    {
        $this->loginUser($user);
        foreach ($this->getProviderData($provider) as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    public function validation($user, $provider)
    {
        $this->loginUser($user);
        foreach ($this->getProviderData($provider) as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testUpdateSuccessAdmin()
    {
        $this->init();
        $this->success($this->admin, 'successAdmin');
    }

    /** @test */
    public function testUpdateSuccessBuyer()
    {
        $this->init();
        $this->success($this->buyer, 'successBuyer');
    }

    /** @test */
    public function validationForAdmin()
    {
        $this->init();
        $this->validation($this->admin, 'validationAdmin');
    }

    /** @test */
    public function validationForBuyer()
    {
        $this->init();
        $this->validation($this->buyer, 'validationBuyer');
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->trackingNumberId = 1;
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->trackingNumberId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
