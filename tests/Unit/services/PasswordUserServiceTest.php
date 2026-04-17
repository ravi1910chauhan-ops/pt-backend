<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Services\Auth\PasswordUserService;
use Tests\TestCase;

class PasswordUserServiceTest extends TestCase
{
    public function testChangePassword()
    {
        $user = User::factory()->create();
        $result = (new PasswordUserService())->changePassword($user, 'newPassword');

        $this->assertEquals(true, $result);
    }

    public function testResetPassword()
    {
        $user = User::factory()->create();
        $result = (new PasswordUserService())->resetPassword($user, 'newPassword');

        $this->assertEquals(true, $result);
    }
}
