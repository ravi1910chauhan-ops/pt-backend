<?php

namespace Tests\Unit\requests;

use App\Models\Payment\Payment;
use App\Http\Requests\Api\Payment\PaymentUpdate;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class PaymentUpdateTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $serial = Payment::factory()->create();
        $service = new PaymentUpdate();
        $service->userId = UsersTableSeeder::USER_BUYER;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
