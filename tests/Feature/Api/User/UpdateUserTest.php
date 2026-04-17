<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateUserTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $userId;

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
        return '/user/' . $this->userId;
    }

    /** @test */
    public function testUpdateSuccess()
    {
        /** @var User $user */
        $user = User::factory()->create(['uid' => 123, 'email' => 'john.doe@nosend.net']);
        $admin = User::factory(['role_id' => User::ROLE_ADMIN, 'email_verified_at' => time()])->create();
        $this->loginUser($admin);
        UserProfile::factory([
            'user_id' => $user->id,
            'cell_phone' => '+12345678901',
            'social_security' => '999999999'
        ])->create();

        $this->userId = $user->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        /** @var User $user */
        $user = User::factory()
            ->create(['role_id' => User::ROLE_BUYER, 'uid' => 123, 'email' => 'john.doe@nosend.net']);
        $userForValidation = User::factory()->create(['role_id' => User::ROLE_BUYER, 'uid' => 124]);
        $admin = User::factory(['role_id' => User::ROLE_ADMIN, 'email_verified_at' => time()])->create();
        $this->loginUser($admin);
        UserProfile::factory(
            [
                'user_id' => $user->id,
                'cell_phone' => '+11234567890',
                'social_security' => '111111111'
            ]
        )->create();

        UserProfile::factory(
            [
                'user_id' => $userForValidation->id,
                'cell_phone' => '+11234567891',
                'social_security' => '111111112'
            ]
        )->create();

        $this->userId = $user->id;
        foreach ($this->getProviderData('validation') as $data) {
            echo $data['dataComment'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            foreach ($data['response']['result'] as $fragment) {
                $response->assertJsonFragment($fragment);
            }
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        /** @var User $user */
        $admin = User::factory(['role_id' => User::ROLE_ADMIN, 'email_verified_at' => time()])->create();
        $this->loginUser($admin);

        $this->userId = 9999;
        foreach ($this->getProviderData('validationId') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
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
