<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Receiving\ReceivingDelete;
use Tests\TestCase;

class ReceivingDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new ReceivingDelete())->rules();

        $this->assertIsArray($result);
    }
}
