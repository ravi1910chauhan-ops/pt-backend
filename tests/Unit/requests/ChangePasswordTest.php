<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\ChangePassword;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    public function testRules()
    {
        $result = (new ChangePassword())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new ChangePassword())->authorize();

        $this->assertFalse($result);
    }
}
