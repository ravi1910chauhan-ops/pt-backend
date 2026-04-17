<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\LoginUser;
use Tests\TestCase;

class LoginUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new LoginUser())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new LoginUser())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new LoginUser())->filters();

        $this->assertIsArray($result);
    }
}
