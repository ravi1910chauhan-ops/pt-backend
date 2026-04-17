<?php

namespace Tests\Feature\Api\User;

use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Auth\UserToken;

class LoginTest extends ApiTestCase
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
        return '/user/login';
    }

    /** @test */
    public function testLoginFirst()
    {
        $this->seed(UsersTableSeeder::class);
        foreach ($this->getProviderData('loginFirst') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertCreated()
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testLoginSuccess()
    {
        $user = User::factory(['email' => 'testLogin@nosend.net',
            'password' => Hash::make('Password_0'),
            'email_verified_at' => time()])->create();

        $code = UserToken::factory(
            [
                'user_id' => $user->id,
                'token' => random_int(100000, 999999),
                'action' => UserToken::ACTION_VERIFICATION_CODE
            ]
        )->create();

        $this->post('/user/verify-code',[
            'email' => 'testLogin@nosend.net',
            'code' => $code->token
        ])->assertStatus(201);

        foreach ($this->getProviderData('loginSuccess') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertCreated()
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }
}
