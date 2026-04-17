<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\CreateUser;
use Tests\TestCase;

class CreateUserTest extends TestCase
{
    public function testRules()
    {
        $result = (new CreateUser())->rules();

        $this->assertIsArray($result);
    }
}
