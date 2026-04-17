<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\ChangeEmail;
use Tests\TestCase;

class ChangeEmailTest extends TestCase
{
    public function testRules()
    {
        $result = (new ChangeEmail())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new ChangeEmail())->authorize();

        $this->assertFalse($result);
    }
}
