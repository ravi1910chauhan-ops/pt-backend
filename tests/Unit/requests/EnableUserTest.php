<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\EnableUser;
use Tests\TestCase;

class EnableUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new EnableUser())->rules();

        $this->assertIsArray($result);
    }
}
