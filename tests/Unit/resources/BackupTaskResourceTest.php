<?php
namespace Tests\Unit\resources;

use App\Http\Resources\Api\Backup\BackupTaskResource;
use App\Models\Backup\BackupTask;
use Tests\TestCase;
use Mockery;

class BackupTaskResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $model = BackupTask::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new BackupTaskResource($model))->toArray($request);

        $this->assertIsArray($result);
    }
}
