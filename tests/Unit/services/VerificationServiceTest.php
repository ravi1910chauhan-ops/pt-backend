<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Services\Auth\VerificationService;
use App\Services\Sms\SmsService;
use Illuminate\Support\Str;
use Mockery;
use Tests\TestCase;

class VerificationServiceTest extends TestCase
{
    public function testSendCode()
    {
        $method = 'phone';
        $user = User::factory()->create(['phone_verified_at' => time()]);
        $profile = $user->profile;
        $mock = Mockery::mock(SmsService::class);
        $mock->shouldReceive('sendMessage')->andReturn(true);
        UserToken::factory()->create([
            'user_id' => $user->id,
            'action' => UserToken::ACTION_VERIFICATION_CODE
        ]);

        $result = (new VerificationService($mock))->sendCode($user, $method, $profile->cell_phone);
        $this->assertEquals(true, $result);

        $result = (new VerificationService($mock))->sendVerificationCode($user, $profile->cell_phone);
        $this->assertEquals(true, $result);
    }

    public function testVerifyCode()
    {
        $code = Str::random();
        $user = User::factory()->create();
        UserToken::factory()->create([
            'user_id' => $user->id,
            'token' => $code,
            'action' => UserToken::ACTION_VERIFICATION_CODE
        ]);
        $mock = Mockery::mock(SmsService::class);

        $result = (new VerificationService($mock))->verifyCode($user, $code);

        $this->assertEquals(true, $result);
    }
}
