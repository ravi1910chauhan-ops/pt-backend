<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class GetCurrentUserTest extends ApiTestCase
{
    use ProviderDataTrait;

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
        return '/user/current';
    }

    /** @test */
    public function testGetUserCurrentSuccess()
    {
        /** @var User $user */
        $user = User::factory()->create(['uid' => 123]);
        $this->loginUser($user);
        UserProfile::factory(['user_id' => $user->id])->create();

        foreach ($this->getProviderData('current') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testPermissionSuccess()
    {
        $users = [
            User::factory()->create(['role_id' => User::ROLE_ADMIN]),
            User::factory()->create(['role_id' => User::ROLE_MANAGER]),
            User::factory()->create(['role_id' => User::ROLE_BUYER]),
            User::factory()->create(['role_id' => User::ROLE_RECEIVER]),
        ];
        foreach ($users as $user) {
            /** @var User $user */
            $this->loginUser($user);
            UserProfile::factory(['user_id' => $user->id])->create();

            foreach ($this->getProviderData('current') as $data) {
                $response = $this->send($this->getMethod(), $this->getUrl());
                $response->assertStatus(200)
                    ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

                $permissions = $data['permission'][$user->role_id];
                foreach ($permissions as $permission)
                {
                    $response->assertSeeText($permission);
                }
            }
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->userId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
