<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Notifications\Api\User\EmailVerification;
use Illuminate\Support\Facades\Notification;
use Tests\ApiTestCase;

use \Tests\ProviderDataTrait;

class EmailResendTest extends ApiTestCase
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
        return '/email/resend';
    }

    /** @test */
    public function testEmailResendSuccess()
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $this->send($this->getMethod(), $this->getUrl(), ['email' => $user->email])
        ->assertNoContent();
        Notification::assertSentTo($user, EmailVerification::class);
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

    public function testDeactivateOldTokenAfterResend()
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $token = UserToken::factory()->create(
            ['user_id' => $user->id, 'action' => UserToken::ACTION_EMAIL_VERIFICATION]
        );
        $this->send($this->getMethod(), $this->getUrl(), ['email' => $user->email])
            ->assertNoContent();
        $this->assertDatabaseMissing('user_tokens', ['token' => $token->token]);
    }
}
