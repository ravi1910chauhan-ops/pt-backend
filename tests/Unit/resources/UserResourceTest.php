<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Auth\UserResource;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    public function testToArray()
    {
        $user = User::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new UserResource($user))->toArray($request);

        $this->assertIsArray($result);
    }
}
