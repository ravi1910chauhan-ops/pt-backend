<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Notifications\Api\User\AccountCreationVerification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Database\Seeders\UsersTableSeeder;
use Tests\PermissionTestTrait;

class CreateUserTest extends ApiTestCase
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
        return '/user/create';
    }

    /** @test */
    public function testCreateUserSuccess()
    {
        $this->loginUser();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }

            $this->assertDatabaseHas('users', ['email' => $data['request']['email']]);
            $user = User::byEmail($data['request']['email'])->firstOrFail();
            Notification::assertSentTo($user, AccountCreationVerification::class);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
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
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }

}
