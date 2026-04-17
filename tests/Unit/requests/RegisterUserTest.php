<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\RegisterUser;
use Tests\TestCase;

class RegisterUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new RegisterUser())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new RegisterUser())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new RegisterUser())->filters();

        $this->assertIsArray($result);
    }
}
