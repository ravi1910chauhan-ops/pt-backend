<?php

namespace Tests\Unit\services;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Auth\UserDeviceToken;
use App\Services\Auth\DeviceTokenService;
use Tests\TestCase;

class DeviceTokenServiceTest extends TestCase
{
    /**
     * @throws GeneralException
     */
    public function testGenerateToken()
    {
        $user = User::factory()->create();
        $result = (new DeviceTokenService())->generateToken($user);

        $this->assertEquals(true, $result instanceof UserDeviceToken);
    }
}
