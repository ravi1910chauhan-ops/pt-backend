<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\User\UpdateUser;
use App\Models\Auth\User;
use Tests\TestCase;

class UpdateUserTest extends TestCase
{
    public function testRules()
    {
        $this->markTestSkipped('please review');
        $user = User::factory()->create();
        $service = new UpdateUser();
        $service->user = $user;
        $result = $service->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $this->markTestSkipped('please review');
        $user = User::factory()->create();
        $result = (new UpdateUser())->authorize($user);

        $this->assertTrue($result);
    }
}
