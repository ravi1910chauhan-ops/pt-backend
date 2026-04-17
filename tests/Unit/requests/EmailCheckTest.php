<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\EmailCheck;
use Tests\TestCase;

class EmailCheckTest extends TestCase
{
    public function testRules()
    {
        $result = (new EmailCheck())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new EmailCheck())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new EmailCheck())->filters();

        $this->assertIsArray($result);
    }

    public function testMessages()
    {
        $result = (new EmailCheck())->messages();

        $this->assertIsArray($result);
    }
}
