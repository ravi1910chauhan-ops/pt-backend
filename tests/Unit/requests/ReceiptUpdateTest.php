<?php

namespace Tests\Unit\requests;

use App\Models\Receipt\Receipt;
use App\Http\Requests\Api\Receipt\ReceiptUpdate;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class ReceiptUpdateTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $receipt = Receipt::factory()->create();
        $service = new ReceiptUpdate();
        $service->item = $receipt;
        $service->userId = UsersTableSeeder::USER_BUYER;
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
