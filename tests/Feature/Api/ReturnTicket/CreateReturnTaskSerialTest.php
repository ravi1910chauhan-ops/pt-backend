<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Helpers\RandomHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\ReturnTask\ReturnTask;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class CreateReturnTaskSerialTest extends ApiTestCase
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
        return '/return-task/serial';
    }

    /** @test */
    public function testCreateSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(201);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->markTestSkipped('https://teamjiragbk.atlassian.net/browse/BT-5475');
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($this->admin);
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER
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
