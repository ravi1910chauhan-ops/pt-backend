<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\PhoneCheck;
use Tests\TestCase;

class PhoneCheckTest extends TestCase
{
    public function testRules()
    {
        $result = (new PhoneCheck())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new PhoneCheck())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new PhoneCheck())->filters();

        $this->assertIsArray($result);
    }
}
