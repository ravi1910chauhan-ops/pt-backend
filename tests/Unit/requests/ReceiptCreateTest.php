<?php

namespace Tests\Unit\requests;

use App\Models\Payment\Payment;
use App\Http\Requests\Api\Receipt\ReceiptCreate;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class ReceiptCreateTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $payment = Payment::factory()->create();
        $service = new ReceiptCreate();
        $service->userId = UsersTableSeeder::USER_BUYER;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
