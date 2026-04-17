<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Models\Profile\UserProfile;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;

class EmailVerificationTest extends ApiTestCase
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
        return '/email/verification';
    }

    /** @test */
    public function testEmailVerificationSuccess()
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        UserProfile::factory()->create(['user_id' => $user->id]);
        $token = UserToken::factory()->create(
            ['user_id' => $user->id, 'action' => UserToken::ACTION_EMAIL_VERIFICATION]
        );
        $this->loginUser($user);
        $this->get('/user/current')->assertForbidden();
        $this->send($this->getMethod(), $this->getUrl(), ['token' => $token->token])->assertNoContent();
        $this->assertDatabaseMissing('user_tokens', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('users', ['id' => $user->id, 'email_verified_at' => null]);
        $user->refresh();

        $this->loginUser($user);
        $response = $this->get('/user/current')->assertOk();

        //Check status
        $response->assertJsonFragment(['status' => 2]);
    }

    /** @test */
    public function testValidation()
    {
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }
}
