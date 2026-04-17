<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class ChangePasswordTest extends ApiTestCase
{
    use ProviderDataTrait;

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
        return '/user/change-password';
    }

    /** @test */
    public function testChangePasswordSuccess()
    {
        $this->seed(UsersTableSeeder::class);

        $roles = [
            User::find(UsersTableSeeder::DEFAULT_ADMIN),
            User::find(UsersTableSeeder::USER_BUYER),
            User::find(UsersTableSeeder::USER_MANAGER),
            User::find(UsersTableSeeder::USER_RECEIVER)];

        foreach ($roles as $role) {
            $this->loginUser($role);
            foreach ($this->getProviderData('success') as $data) {
                $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
                $response->assertStatus(204);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::find(UsersTableSeeder::DEFAULT_ADMIN);
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
