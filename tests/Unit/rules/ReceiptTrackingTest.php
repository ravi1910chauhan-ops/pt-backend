<?php

namespace Tests\Unit\rules;

use App\Http\Rules\ReceiptTracking;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class ReceiptTrackingTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        /** @var TrackingNumber $firstTrackingNumber */
        $firstTrackingNumber = TrackingNumber::factory()->create(['received' => false, 'created_by' => UsersTableSeeder::USER_BUYER]);

        /** @var TrackingNumber $secondTrackingNumber */
        $secondTrackingNumber = TrackingNumber::factory()->create(['received' => false, 'created_by' => UsersTableSeeder::USER_BUYER]);

        $result = (new ReceiptTracking(null, false))->passes('trackingNumbers', [$firstTrackingNumber->id, $secondTrackingNumber->id]);

        $this->assertIsBool($result);

        $this->assertIsString((new ReceiptTracking(null, false))->message());

        $this->assertIsString((new ReceiptTracking(null, false))->getValidationErrorKey());
    }
}
