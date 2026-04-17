<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\EmailVerificationVerification;
use Tests\TestCase;

class EmailVerificationVerificationTest extends TestCase
{
    public function testRules()
    {
        $result = (new EmailVerificationVerification())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new EmailVerificationVerification())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new EmailVerificationVerification())->filters();

        $this->assertIsArray($result);
    }

    public function testMessages()
    {
        $result = (new EmailVerificationVerification())->messages();

        $this->assertIsArray($result);
    }
}
