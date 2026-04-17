<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use Database\Seeders\UsersTableSeeder;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class UserCheckVerificationCodeTest extends ApiTestCase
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
        return '/user/phone/verify-code';
    }

    public function testVerificationCodeSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        /** @var User $user */
        $user = User::factory(['email' => 'johndoe@nosend.net', 'phone_verified_at' => null])->create();
        /** @var UserToken $code */
        $code = UserToken::factory(
            [
                'user_id' => $user->id,
                'token' => random_int(100000, 999999),
                'action' => UserToken::ACTION_PHONE_VERIFICATION_CODE
            ]
        )->create();
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl(), ['code' => $code->token]);
        $response->assertStatus(204);
    }

    /** @test */
    public function testValidation()
    {
        $user = User::factory(['email' => 'johndoe@nosend.net', 'phone_verified_at' => null])->create();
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
