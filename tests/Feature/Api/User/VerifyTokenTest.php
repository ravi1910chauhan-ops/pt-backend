<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Illuminate\Support\Str;
use Tests\ProviderDataTrait;

class VerifyTokenTest extends ApiTestCase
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
        return '/user/verify-token';
    }

    public function testVerifyResetToken()
    {
        $user = User::factory()->create(['email' => 'john@example.com']);
        $token = base64_encode(hash('sha512', (Str::random(32))));
        UserToken::factory()->create(
            [
                'expires_at' => time() + config('api.expiresResetPasswordTimeLink'),
                'user_id' => $user->id,
                'action' => UserToken::ACTION_CHANGE_PASSWORD,
                'token' => $token,
            ]
        );

        $response = $this->send($this->getMethod(), $this->getUrl(), [
            'token' => $token,
            'action' => UserToken::ACTION_CHANGE_PASSWORD,
        ]);
        $response->assertStatus(204);
    }

    /**
     * @test
     * @throws \Exception
     */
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
