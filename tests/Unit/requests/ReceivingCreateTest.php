<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Receiving\ReceivingCreate;
use Tests\TestCase;
use Database\Seeders\UsersTableSeeder;

class ReceivingCreateTest extends TestCase
{
    public function testRules()
    {
        $service = new ReceivingCreate();
        $service->buyerId = UsersTableSeeder::USER_BUYER;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
