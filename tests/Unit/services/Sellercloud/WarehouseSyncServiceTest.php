<?php

namespace Tests\Unit\services\Sellercloud;

use App\Models\Synchronize\SynchronizeLog;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\WarehouseSyncService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WarehouseSyncServiceTest extends TestCase
{
    /**
     * Scenario:
     */
    public function testUpdate()
    {
        $warehouse1 = Warehouse::factory()->create(['warehouse_id' => 'DELAWARE 101']);
        $warehouse2 = Warehouse::factory()->create(['warehouse_id' => 'SWATH']);
        $warehouse3 = Warehouse::factory()->create(['warehouse_id' => 'Seaford']);
        $warehouse4 = Warehouse::factory()->create(['warehouse_id' => 'Lakewood']);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get Warehouses list
            ->push(require __DIR__ . '/Mock/Warehouse/update/GetWarehousesMock.php', 200);

        (new WarehouseSyncService())->sync();

        // ASSERT
        $warehouse1->refresh();
        $warehouse2->refresh();
        $warehouse3->refresh();
        $warehouse4->refresh();

        $this->assertEquals(128, $warehouse1->sync_id);
        $this->assertEquals(127, $warehouse2->sync_id);
        $this->assertEquals(129, $warehouse3->sync_id);
        $this->assertEquals(null, $warehouse4->sync_id);

        $logItem1 = SynchronizeLog::where(['entity_id' => $warehouse1->id])->first();
        $logItem2 = SynchronizeLog::where(['entity_id' => $warehouse2->id])->first();
        $logItem3 = SynchronizeLog::where(['entity_id' => $warehouse3->id])->first();

        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem1->status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem2->status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem3->status);
    }
}
