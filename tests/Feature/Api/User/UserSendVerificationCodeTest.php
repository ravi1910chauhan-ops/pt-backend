<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class UserSendVerificationCodeTest extends ApiTestCase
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
        return '/user/phone/send-code';
    }

    /** @test */
    public function testSendCodeSuccess()
    {
        $this->markTestSkipped();
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->loginUser(User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->first());
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
