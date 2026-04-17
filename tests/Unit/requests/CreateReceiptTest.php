<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Receipt\ReceiptCreate;
use Tests\TestCase;

class CreateReceiptTest extends TestCase
{
    public function testRules()
    {
        $result = (new ReceiptCreate())->rules();

        $this->assertIsArray($result);
    }
}
