<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\SetPassword;
use Tests\TestCase;

class UpdateCurrentUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new SetPassword())->rules();

        $this->assertIsArray($result);
    }

    public function testMessages()
    {
        $result = (new SetPassword())->messages();

        $this->assertIsArray($result);
    }
}
