<?php

namespace Tests\Unit\services;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Services\Auth\EmailVerificationService;
use Tests\TestCase;
use Throwable;

class EmailVerificationServiceTest extends TestCase
{
    /**
     * @throws GeneralException
     * @throws Throwable
     */
    public function testGenerateToken()
    {
        $user = User::factory()->create();
        $result = (new EmailVerificationService())->generateToken($user);

        $this->assertEquals(true, $result instanceof UserToken);
    }
}
