<?php
namespace Tests\Unit\commands;

use Tests\TestCase;

class CreateUserTest extends TestCase
{
   public function testPasses()
    {
        $this->artisan('user:create test_create@nosend.net Password_0 3 1')->assertExitCode(0);
    }
}
