<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Csv\User\UserCsvResource;
use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Profile\UserProfile;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class UserCsvResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $user = User::factory()->create();
        UserProfile::factory()->create(['user_id' => $user->id]);
        $request = Mockery::mock(Request::class);
        $result = (new UserCsvResource($user))->toArray($request);

        $this->assertIsArray($result);
    }
}
