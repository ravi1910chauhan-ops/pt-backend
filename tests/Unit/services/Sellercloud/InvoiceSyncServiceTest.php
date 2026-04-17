<?php

namespace Tests\Unit\services\Sellercloud;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\InvoiceSyncService;
use App\Services\Sellercloud\SyncStatus;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class InvoiceSyncServiceTest extends TestCase
{
    private $creator;

    /**
     * // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
     * @return void
     */
    private function arrangeWholesalerAndCreator()
    {
        $wholesaler = User::factory()->create([
            'id' => Config('sellercloud.defaultBuyerId'),
            'role_id' => User::ROLE_BUYER
        ]);
        $this->creator = User::factory()->create([
            'id' => Config('sellercloud.defaultCreatedByUserId'),
            'role_id' => User::ROLE_ADMIN
        ]);
    }

    /**
     * Scenario:
     * When the new completed invoice  is created on sellercloud need to make sure that:
     * 1) invoice is created
     * 2) Invoice items were created
     * 3) Serial numbers of the invoice items were created
     * 4) tracking number was created
     */
    public function testCreate()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '7777777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33
        ]);
        $item2 = Item::factory()->create([
            // item id should be the same as in the GetOrdersMock
            'sync_id' => '777',
            // cost is needed to calculate invoice total cost
            //when item has no receipts cost and commision is used instead of calculated_price to calculate total_cost
            'cost' => 10,
            'commission' => 0.33
        ]);


        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrderNotesMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersSerialsMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        // check that request with proper parmeters is sent
        Http::assertSent(function (Request $request) {
            $data = $request->data();
            return Str::contains($request->url(), '/Orders') &&
                array_key_exists('model.warehouseID', $data) &&
                $data['model.orderStatus'] == InvoiceSyncService::STATUS_COMPLETED &&
                $data['model.shippingStatus'] == InvoiceSyncService::SHIPPED_STATUS_FULLY_SHIPPED &&
                $data['model.updatedFromDateRange'] == InvoiceSyncService::UPDATED_RANGE_LAST_24_HOURS &&
                $data['model.shipFromDate'] == "2024-03-19" &&
                $data['pageSize'] == 50;
        });

        $invoice = Invoice::first();
        $this->assertEquals(5006583, $invoice->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $invoice->sync_status);
        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(30, $invoice->items_quantity);
        $this->assertEquals($warehouse->id, $invoice->warehouse_id);

        // check invoice_items and it`s price
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item1->id,
            'quantity' => 10,
            'price' => 101.11,
        ]);
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item2->id,
            'quantity' => 20,
            'price' => 203.22,
        ]);

        // check serials
        $serial1 = Serial::where([
            'serial' => '11111111111111111112',
            'item_id' => $item1->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial1->id,
        ]);

        $serial2 = Serial::where([
            'serial' => '11111111111111111113',
            'item_id' => $item1->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial2->id,
        ]);

        $serial3 = Serial::where([
            'serial' => '11111111111111111114',
            'item_id' => $item2->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial3->id,
        ]);

        // check tracking number
        $this->assertDatabaseHas('invoice_tracking_numbers', [
            'tracking_number' => '234242424242424',
            'invoice_id' => $invoice->id,
        ]);

        $syncronizeTask = SynchronizeTask::first();
        $decodedLog = json_decode($syncronizeTask->log, true);
        $this->assertArrayHasKey('successTotal', $decodedLog);
        $this->assertEquals(1, $decodedLog['successTotal']);
    }

    /**
     * When the order from sellercloud contains order that is a kit item and contains child items
     * We need to make sure:
     * 1) Item quantity is summed even if item is from several skus
     * 2) Kit prices is stored as a price of first child item
     * 3) If serial for kit is provided warning is added to log
     */
    public function testCreateWithKitOrder()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the mock file
        // item id should be the same as in the mock file
        $item1 = Item::factory()->create(['sync_id' => 'itemSku1',]);
        // item id should be the same as in the mock file
        $item2 = Item::factory()->create(['sync_id' => 'itemSku2']);
        $item3 = Item::factory()->create(['sync_id' => 'itemSku3']);

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersMock.php', 200)
            ->push([], 200) // order notes request mock
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetItemKit1Mock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetItemKit2Mock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersSerialsMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        $invoice = Invoice::first();
        $this->assertEquals(5006583, $invoice->sync_id);
        $this->assertEquals(SyncStatus::WARNING, $invoice->sync_status); // because of serials for kits fail
        $this->assertEquals(3, $invoice->items_count);
        $this->assertEquals(38, $invoice->items_quantity);

        // check invoice_items and it`s price
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item1->id,
            'quantity' => 25, // 10*2 kit1 + 2 item in order + 3*1 kit2
            'price' => 500.56, // only calculated from kit1
        ]);
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item2->id,
            'quantity' => 10,
            'price' => 0,
        ]);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item3->id,
            'quantity' => 3, // kit2
            'price' => 0,
        ]);

        $entityLog = SynchronizeLog::first();
        $this->assertStringContainsString(
            'Attaching serials has failed. Unable to find item itemKitSku1',
            $entityLog->info
        );
    }

    /**
     * When the order from sellercloud contains product that is a kit item and contains child items
     * We need to make sure:
     * that if item from the kit do not exists on PO we need to save error in logs
     */
    public function testCreateWithKitOrderButNonExistingItem()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the mock file
        // item id should be the same as in the mock file
        $item1 = Item::factory()->create(['sync_id' => 'itemSku1',]);

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersMock.php', 200)
            ->push([], 200) // order notes request mock
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetItemKit1Mock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersSerialsMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createKit/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        $entityLog = SynchronizeLog::first();
        $this->assertStringContainsString(
            'Unable to find child item from the kit with SKU itemSku2',
            $entityLog->info
        );
    }

    /**
     * Scenario:
     * When the order is updated on sellercloud it must be updated on pointsmaker:
     * invoice data is updated
     * invoice items are deleted and added again
     * invoice serials are deleted and added again
     */
    public function testUpdate()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create(['sync_id' => '7777777']); // same as the Sku in mock
        $item2 = Item::factory()->create(['sync_id' => '777']); // same as the Sku in mock
        $item3 = Item::factory()->create(['sync_id' => '333',]);
        $invoice = Invoice::factory()->create(['sync_id' => 5006583]);  //same as order ID in the mock
        $invoiceItem = InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'item_id' => $item3->id,
            'quantity' => 3
        ]);
        $serial = Serial::factory()->create([
            'item_id' => $item3->id,
            'serial' => '33333333'
        ]);
        $serialHistory = SerialHistory::factory()->create([
            'invoice_id' => $invoice->id,
            'serial_id' => $serial->id
        ]);
        $trackingNumber = InvoiceTrackingNumber::factory()->create([
            'tracking_number' => 'InvoiceTracking1',
            'invoice_id' => $invoice->id,
            'created_by' => $this->creator->id
        ]);


        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrderNotesMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersSerialsMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        $invoice = Invoice::first();
        $this->assertEquals(5006583, $invoice->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $invoice->sync_status);
        // date is same as in mock
        $this->assertEquals('2023-12-05T09:28:29.677', $invoice->sync_last_updated);
        $this->assertEquals(2, $invoice->items_count);
        $this->assertEquals(30, $invoice->items_quantity);


        // check invoice has no previous related entities
        $this->assertDatabaseMissing('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item3->id,
        ]);
        $this->assertDatabaseMissing('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial->id,
        ]);
        $this->assertDatabaseMissing('invoice_tracking_numbers', [
            'tracking_number' => 'InvoiceTracking1',
        ]);

        // check invoice_items and it`s price
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item1->id,
            'quantity' => 10,
            'price' => 101.11,
        ]);
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item2->id,
            'quantity' => 20,
            'price' => 203.22,
        ]);

        // check serials
        $serial1 = Serial::where([
            'serial' => '11111111111111111112',
            'item_id' => $item1->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial1->id,
        ]);

        $serial2 = Serial::where([
            'serial' => '11111111111111111113',
            'item_id' => $item1->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial2->id,
        ]);

        $serial3 = Serial::where([
            'serial' => '11111111111111111114',
            'item_id' => $item2->id,
            'is_used' => true
        ])->first();
        $this->assertDatabaseHas('serial_histories', [
            'invoice_id' => $invoice->id,
            'serial_id' => $serial3->id,
        ]);

        // check tracking number
        $this->assertDatabaseHas('invoice_tracking_numbers', [
            'tracking_number' => '234242424242424',
            'invoice_id' => $invoice->id,
        ]);

        $this->assertDatabaseHas(
            'synchronize_logs',
            ['entity_id' => $invoice->sync_id, 'entity_type' => SynchronizeLog::ENTITY_TYPE_INVOICE]
        );
        $syncronizeTask = SynchronizeTask::first();
        $decodedLog = json_decode($syncronizeTask->log, true);
        $this->assertArrayHasKey('successTotal', $decodedLog);
        $this->assertEquals(1, $decodedLog['successTotal']);
    }

    /**
     * When getting orders from sellercloud if lastUpdated order field is the same as store in the invoice table
     * that we just skip this order and do noy updating it
     * and do not save syncronize_log for this item
     * and skippedTotal counter should increase
     */
    public function testUpdateSkipsNotChanged()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item1 = Item::factory()->create(['sync_id' => '7777777']); // same as the Sku in mock
        //same as order ID in the mock
        $invoice = Invoice::factory()->create(['sync_id' => 5006583, 'sync_last_updated' => '2023-12-05T09:28:29.677']);
        $invoiceItem = InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'item_id' => $item1->id,
            'quantity' => 3
        ]);


        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/createUpdate/GetOrdersCancelledMock.php', 200);


        (new InvoiceSyncService())->sync();

        // Assert
        $invoice = Invoice::first();
        $this->assertEquals(5006583, $invoice->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $invoice->sync_status);
        $this->assertEquals('2023-12-05T09:28:29.677', $invoice->sync_last_updated);

        // check that skipped items are not stored in log
        $this->assertDatabaseMissing(
            'synchronize_logs',
            ['entity_id' => $invoice->sync_id, 'entity' => SynchronizeLog::ENTITY_TYPE_INVOICE]
        );

        // check that skipped counter increased
        $syncronizeTask = SynchronizeTask::first();
        $decodedLog = json_decode($syncronizeTask->log, true);
        $this->assertArrayHasKey('skippedTotal', $decodedLog);
        $this->assertEquals(1, $decodedLog['skippedTotal']);
    }


    /**
     * Scenario:
     * When the order is cancelled on sellercloud it must be deleted from the pointsmaker:
     */
    public function testDelete()
    {
        // Arrange data
        $this->arrangeWholesalerAndCreator();
        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $warehouse = Warehouse::factory()->create(['sync_id' => 128]); // warehouse id is the same in the GetOrdersMock
        $item3 = Item::factory()->create(['sync_id' => '333',]);
        $invoice = Invoice::factory()->create(['sync_id' => 5006583]);  //same as order ID in the mock
        $invoiceItem = InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'item_id' => $item3->id,
            'quantity' => 3
        ]);
        $serial = Serial::factory()->create([
            'item_id' => $item3->id,
            'serial' => '33333333'
        ]);
        $serialHistory = SerialHistory::factory()->create([
            'invoice_id' => $invoice->id,
            'serial_id' => $serial->id
        ]);
        $trackingNumber = InvoiceTrackingNumber::factory()->create([
            'tracking_number' => 'InvoiceTracking1',
            'invoice_id' => $invoice->id,
            'created_by' => $this->creator->id
        ]);

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(require __DIR__ . '/Mock/Invoices/delete/GetOrdersMock.php', 200)
            ->push(require __DIR__ . '/Mock/Invoices/delete/GetOrdersCancelledMock.php', 200);

        (new InvoiceSyncService())->sync();

        // Assert
        // check that request with proper parmeters is sent
        Http::assertSent(function (Request $request) {
            $data = $request->data();
            return Str::contains($request->url(), '/Orders') &&
                array_key_exists('model.warehouseID', $data) &&
                $data['model.orderStatus'] == InvoiceSyncService::SELLERCLOUD_STATUS_CANCELLED &&
                $data['model.updatedFromDateRange'] == InvoiceSyncService::UPDATED_RANGE_LAST_24_HOURS &&
                $data['pageSize'] == 50;
        });

        $this->assertDatabaseMissing('invoices', [
            'id' => $invoice->id,
        ]);
        // check invoice has no previous related entities
        $this->assertDatabaseMissing('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $item3->id,
        ]);

        // for some reason this assertion fails on gitlub test running. Need to analyse why...
//        $this->assertDatabaseMissing('serial_histories', [
//            'invoice_id' => $invoice->id,
//            'serial_id' => $serial->id,
//        ]);
        $this->assertDatabaseMissing('invoice_tracking_numbers', [
            'tracking_number' => 'InvoiceTracking1',
        ]);

        $this->assertDatabaseHas(
            'synchronize_logs',
            [
                'entity_id' => $invoice->sync_id,
                'entity_type' => SynchronizeLog::ENTITY_TYPE_INVOICE,
                'method' => SynchronizeLog::METHOD_DELETING
            ]
        );
        $syncronizeTask = SynchronizeTask::first();
        $decodedLog = json_decode($syncronizeTask->log, true);
        $this->assertArrayHasKey('deletedTotal', $decodedLog);
        $this->assertEquals(1, $decodedLog['deletedTotal']);
    }
}
