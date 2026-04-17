<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\EmailVerificationResend;
use Tests\TestCase;

class EmailVerificationResendTest extends TestCase
{
    public function testRules()
    {
        $result = (new EmailVerificationResend())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new EmailVerificationResend())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new EmailVerificationResend())->filters();

        $this->assertIsArray($result);
    }

    public function testMessages()
    {
        $result = (new EmailVerificationResend())->messages();

        $this->assertIsArray($result);
    }
}
