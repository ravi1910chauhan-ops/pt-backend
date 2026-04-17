<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\VerifyToken;
use Tests\TestCase;

class VerifyTokenTest extends TestCase
{
    public function testRules()
    {
        $result = (new VerifyToken())->rules();

        $this->assertIsArray($result);
    }

    public function testMessages()
    {
        $result = (new VerifyToken())->messages();

        $this->assertIsArray($result);
    }
}
