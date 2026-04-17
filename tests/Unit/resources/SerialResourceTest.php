<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Serial\SerialResource;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class SerialResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $serial = Serial::factory()->create();

        $serialHistory = SerialHistory::factory()->create(['serial_id' => $serial->id]);

        $request = Mockery::mock(Request::class);
        $result = (new SerialResource($serialHistory))->toArray($request);

        $this->assertIsArray($result);
    }
}
