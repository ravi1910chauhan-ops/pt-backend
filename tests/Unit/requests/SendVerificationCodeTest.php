<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\SendVerificationCode;
use Tests\TestCase;

class SendVerificationCodeTest extends TestCase
{
    public function testRules()
    {
        $result = (new SendVerificationCode())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new SendVerificationCode())->authorize();

        $this->assertTrue($result);
    }
}
