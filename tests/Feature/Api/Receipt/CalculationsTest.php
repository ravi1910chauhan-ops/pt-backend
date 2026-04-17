<?php

namespace Feature\Api\Receipt;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CalculationsTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;


    /** @test */
    public function testReceiptChanges()
    {
        $user = User::factory()->create(['role_id' => User::ROLE_BUYER]);
        $receipt = Receipt::factory()->create(['notes' => 'hello', 'created_by' => $user->id]);
        $this->assertEquals('hello', $receipt->notes);
    }

    /** @test */
    public function testItems()
    {
        $item = Item::factory()->create(['sku' => '1213']);
        $this->assertEquals('1213', $item->sku);
    }

    /** @test */
    public function testTrackingNumbers()
    {
        $item = TrackingNumber::factory()->create(['tracking_number' => '1213']);
        $this->assertEquals('1213', $item->tracking_number);
    }
}
