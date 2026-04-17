<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\ChangeUserPassword;
use Tests\TestCase;

class ChangeUserPasswordTest extends TestCase
{
    public function testRules()
    {
        $result = (new ChangeUserPassword())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new ChangeUserPassword())->authorize();

        $this->assertFalse($result);
    }
}
