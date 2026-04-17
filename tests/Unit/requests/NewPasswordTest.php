<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\NewPassword;
use Tests\TestCase;

class NewPasswordTest extends TestCase
{
    public function testRules()
    {
        $result = (new NewPassword())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new NewPassword())->authorize();

        $this->assertTrue($result);
    }

    public function testMessages()
    {
        $result = (new NewPassword())->messages();

        $this->assertIsArray($result);
    }
}
