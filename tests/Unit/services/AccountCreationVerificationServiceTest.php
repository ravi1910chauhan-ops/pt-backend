<?php

namespace Tests\Unit\services;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Services\User\AccountCreationVerificationService;
use Tests\TestCase;
use Throwable;

class AccountCreationVerificationServiceTest extends TestCase
{
    /**
     * @throws Throwable
     * @throws GeneralException
     */
    public function testGenerateToken()
    {
        $user = User::factory()->create();
        UserToken::factory()->create([
            'user_id' => $user->id,
            'action' => UserToken::ACTION_ACCOUNT_CREATION_VERIFICATION
        ]);

        $result = (new AccountCreationVerificationService())->generateToken($user);

        $this->assertEquals(true, $result instanceof UserToken);
        
        $user->id =12345678;
        $this->expectException(GeneralException::class);
        $result = (new AccountCreationVerificationService())->generateToken($user);
    }
}
