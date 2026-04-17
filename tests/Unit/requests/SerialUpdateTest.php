<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Serial\SerialUpdate;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use Tests\TestCase;

class SerialUpdateTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $serial = Serial::factory()->create();
        SerialHistory::factory()->create(['serial_id' => $serial->id]);
        $service = new SerialUpdate();
        $service->serial = $serial;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
