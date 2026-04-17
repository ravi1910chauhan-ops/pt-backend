<?php

namespace Tests\Unit\requests;
;
use App\Http\Requests\Api\User\LogoutUser;
use Tests\TestCase;

class LogoutUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new LogoutUser())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new LogoutUser())->authorize();

        $this->assertTrue($result);
    }
}
