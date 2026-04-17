<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Facades\Hash;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class EnableUserTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private const URL_METHOD = '/user/login';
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
        return '/user/enable';
    }

    /** @test */
    public function testDisableEnableSuccess()
    {
        $user = User::factory(['email' => 'new@nosend.net',
            'password' => Hash::make('Password_0'),
            'email_verified_at' => time()])->create();

        $this->post(self::URL_METHOD,[
            'email' => $user->email,
            'password' => 'Password_0'
        ])->assertStatus(201);

        //Login admin
        $this->loginUser();

        //Disable user
        $this->send($this->getMethod(), $this->getUrl(), [
                'id' => $user->id,
                'enable' => false,
            ])->assertStatus(204);

        //try to login as disable user
        $response = $this->post(self::URL_METHOD,[
            'email' => $user->email,
            'password' => 'Password_0'
        ])->assertStatus(422);
        $response->assertSeeText('User is blocked');

        //Enable user
        $this->send($this->getMethod(), $this->getUrl(), [
            'id' => $user->id,
            'enable' => true,
        ])->assertStatus(204);

        //try to login as disable user
        $this->post(self::URL_METHOD,[
            'email' => $user->email,
            'password' => 'Password_0'
        ])->assertStatus(201);
    }

    /** @test */
    public function testDisableMyAccountSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $users = [
            UsersTableSeeder::DEFAULT_ADMIN,
            UsersTableSeeder::USER_MANAGER,
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        foreach ($users as $user) {
            $user = User::find($user);
            $this->loginUser($user);

            //Disable user
            $this->send($this->getMethod(), $this->getUrl(), [
                'userId' => $user->uid,
                'enable' => false,
            ])->assertStatus(204);

            //try to login as disable user
            $response = $this->post(self::URL_METHOD,[
                'email' => $user->email,
                'password' => 'Password_0'
            ])->assertStatus(422);

            $response->assertSeeText('User is blocked');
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
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
