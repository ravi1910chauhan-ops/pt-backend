<?php

namespace Tests\Unit\requests;

use App\Models\Payment\Payment;
use App\Http\Requests\Api\Payment\PaymentChange;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class PaymentChangeTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $payment = Payment::factory()->create();
        $service = new PaymentChange();
        $service->item = $payment;
        $service->userId = UsersTableSeeder::USER_BUYER;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
