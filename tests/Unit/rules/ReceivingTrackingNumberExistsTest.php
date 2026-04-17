<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Unit\rules;

use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;
use App\Http\Rules\ReceivingTrackingNumberExists;

class ReceivingTrackingNumberExistsTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $request = new ReceivingTrackingNumberExists(UsersTableSeeder::USER_BUYER);
        $trackingNumber = TrackingNumber::factory()->create();
        $result = $request->passes('', $trackingNumber->tracking_number);

        $this->assertIsBool($result);
        
        $this->assertIsString($request->message());
        
        $this->assertIsString($request->getValidationErrorKey());
    }
}
