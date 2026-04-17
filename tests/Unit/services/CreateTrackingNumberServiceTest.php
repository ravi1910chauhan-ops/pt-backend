<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Unit\services;

use App\Http\Requests\Api\TrackingNumber\PackageItemsList;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberCreate;
use App\Models\TrackingNumber\TrackingNumber;
use Tests\TestCase;
use App\Services\TrackingNumber\CreateTrackingNumberService;
use App\Models\Auth\User;
use App\Services\TrackingMore\TrackingMore;
use App\Services\Queue\SqsService;

class CreateTrackingNumberServiceTest extends TestCase
{
    public function testCreate()
    {
        $this->seed();
        $trackingMore = new TrackingMore(config('tracking'));
        $sqsService = new SqsService(config('sqs'));
        $service = new CreateTrackingNumberService;
        $request = new TrackingNumberCreate();
        $request->merge(['trackingNumber' => '1234567890']);
        $user = new User;
        $user->id = 1;
        $this->assertIsArray($service->create($request, $user, $trackingMore, $sqsService));
    }

    public function testPackageItems()
    {
        $this->seed();
        /** @var TrackingNumber $trackingNumber */
        $trackingNumber = TrackingNumber::factory()->create();
        $service = new CreateTrackingNumberService;
        $this->assertTrue(count($service->getPackageItems($trackingNumber, new PackageItemsList())) == 0);
    }
}
