<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\VerifyCode;
use Tests\TestCase;

class VerifyCodeTest extends TestCase
{
    public function testRules()
    {
        $result = (new VerifyCode())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new VerifyCode())->authorize();

        $this->assertTrue($result);
    }

    public function testMessages()
    {
        $result = (new VerifyCode())->messages();

        $this->assertIsArray($result);
    }
}
