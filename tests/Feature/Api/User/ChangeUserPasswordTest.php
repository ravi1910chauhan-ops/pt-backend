<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class ChangeUserPasswordTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $userId;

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
        return '/user/' . $this->userId . '/change-password';
    }

    /** @test */
    public function testChangeUserPasswordSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->userId = UsersTableSeeder::USER_BUYER;
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();

        $this->loginUser($admin);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->userId = UsersTableSeeder::USER_BUYER;
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();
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
        $this->userId = 1;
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
        $this->userId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
