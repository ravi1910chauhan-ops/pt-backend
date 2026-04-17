<?php

namespace Tests\Feature\Api\Tracking;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use App\Models\TrackingNumber\TrackingNumber;

class DeleteTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_DELETE;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/tracking-number';
    }

    /** @test */
    public function testDeleteSuccess()
    {
        //Admin can delete any TN
        $this->seed(UsersTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }

        //buyer can delete own TN
        $buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($buyer);
        $tracking = TrackingNumber::factory(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER])->create();
        $response = $this->send($this->getMethod(), $this->getUrl(), ['id' => $tracking->id]);
        $response->assertStatus(204);

    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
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
    public function testAccessForbiddenForBuyer()
    {
        $this->seed(UsersTableSeeder::class);

        //buyer can't delete admin's TN
        $buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($buyer);

        $tracking = TrackingNumber::factory([
            'created_by' => UsersTableSeeder::USER_WHOLESEALER])->create();
        $response = $this->send($this->getMethod(), $this->getUrl(), ['id' => $tracking->id]);

        $response->assertStatus(404);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }

}
