<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\TrackingNumber\TrackingNumberCreate;
use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class TrackingNumberCreateTest extends TestCase
{

    public function testRules()
    {
        $this->seed(UsersTableSeeder::class);
        Auth::loginUsingId(User::query()->where('id', UsersTableSeeder::ADMIN2)->first()->id);
        $result = (new TrackingNumberCreate())->rules();

        $this->assertIsArray($result);
    }
}
