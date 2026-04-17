<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\RecoveryPassword;
use Tests\TestCase;

class RecoveryPasswordTest extends TestCase
{
    public function testRules()
    {
        $result = (new RecoveryPassword())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new RecoveryPassword())->authorize();

        $this->assertTrue($result);
    }

    public function testFilters()
    {
        $result = (new RecoveryPassword())->filters();

        $this->assertIsArray($result);
    }
}
