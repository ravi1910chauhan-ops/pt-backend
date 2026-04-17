<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class GetUserTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $userId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/user/'.$this->userId;
    }

    /** @test */
    public function testGetUserSuccess()
    {
        /** @var User $user */
        $user = User::factory()->create(['uid' => 123]);
        $this->loginUser($user);
        UserProfile::factory(['user_id' => $user->id])->create();

        $this->userId = $user->id;
        foreach ($this->getProviderData('details') as $data) {
            $this->send($this->getMethod(), $this->getUrl())->assertStatus(200)
                    ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

        }
    }

    /** @test */
    public function testNotFound()
    {
        /** @var User $user */
        $user = User::factory()->create(['uid' => 123]);
        $this->loginUser($user);

        $this->userId = 9999;
        $this->send($this->getMethod(), $this->getUrl())->assertStatus(404);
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
