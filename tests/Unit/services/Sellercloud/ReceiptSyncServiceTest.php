<?php

namespace Tests\Unit\services\Sellercloud;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\ReceiptSyncService;
use App\Services\Sellercloud\SyncStatus;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReceiptSyncServiceTest extends TestCase
{
    private $item1;
    private $item2;
    private $receipt;
    private $receiptItem1;
    private $receiptItem2;
    private $warehouse;
    private $creator;

    private function arrangeData()
    {
        $wholesaler = User::factory()->create([
            'id' => Config('sellercloud.defaultBuyerId'),
            'role_id' => User::ROLE_BUYER
        ]);
        $this->creator = User::factory()->create([
            'id' => Config('sellercloud.defaultCreatedByUserId'),
            'role_id' => User::ROLE_ADMIN,
            'warehouse_bin_id' => 13 // set bin id and then check it is the same for creator
        ]);


        // We need to create warehouse with certain ID because items should be attached to some of the warehouses
        $this->warehouse = Warehouse::factory()->create(['sync_id' => 128]);
        // serial numbers are send only for items with sellercloud_serial_required - true
        $this->item1 = Item::factory()->create(['sync_id' => 'sku1', 'sellercloud_serial_required' => true]);
        $this->item2 = Item::factory()->create(['sync_id' => 'sku2', 'sellercloud_serial_required' => true]);
        $this->receipt = Receipt::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'sync_status' => SyncStatus::SYNC_REQUIRED,
            'sync_id' => null,
            'buyer_id' => $wholesaler->id,
            'created_by' => $this->creator->id,
            // only started from this date receipts should synced
            'created_at' => strtotime(Config('sellercloud.receiptsCreatedFromDate'))
        ]);
        $this->receiptItem1 = ReceiptItem::factory()->create([
            'receipt_id' => $this->receipt->id,
            'item_id' => $this->item1->id,
            'received_qty' => 3,
        ]);
        $this->receiptItem2 = ReceiptItem::factory()->create([
            'receipt_id' => $this->receipt->id,
            'item_id' => $this->item2->id,
            'received_qty' => 2,
        ]);

        $serial1 = Serial::factory()->create(['item_id' => $this->item1->id, 'serial' => '111111']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial1->id, 'receipt_id' => $this->receipt->id]);
        $serial2 = Serial::factory()->create(['item_id' => $this->item2->id, 'serial' => '222222']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial2->id, 'receipt_id' => $this->receipt->id]);
    }

    /**
     * Scenario: Given there is a receipt to sync but one of the items on the receipt is not synced
     */
    public function testWhenOneOfTheItemsIsNotSynced()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();
        $this->item2->update(['sync_id' => null]);

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push([], 200);

        (new ReceiptSyncService())->sync();

        // Assert
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals(SynchronizeLog::STATUS_ERROR, $logItem->status);
        $this->assertStringContainsString(
            'Receipt has non-synced items. Please wait until items will be synced',
            $logItem->info
        );
    }


    /**
     * Scenario: Given there is a receipt but all receipt items has a zero recieved quantity
     */
    public function testWhenQuantityOfAllItemsIsZero()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();
        $this->receipt->items()->update(['received_qty' => 0]); // set all receipt items to have an empty quantity

        // Act
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push([], 200);

        (new ReceiptSyncService())->sync();

        // Assert
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals(SynchronizeLog::STATUS_ERROR, $logItem->status);
        $this->assertStringContainsString(
            'Unable to create PO. All receipt items have a 0 received quantity.',
            $logItem->info
        );
    }

    /**
     * Scenario:
     *  Given there is a reeipt that needs to be synced.
     *  We need to ensure that
     * 1) PO is created on sellercloud
     * 2) PO items are stored on the sellercloud
     * 3) PO Receiving session is created
     * 4) Serial numbers are created on the sellecloud
     */
    public function testCreate()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // create PO
            ->push(['Id' => '1618'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/create/GetPurchaseOrderMock.php', 200)
            // create receiving session
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/create/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), '/PurchaseOrders') &&
                isset($data['ShippingAddress']) &&
                $data['ShippingAddress']['FirstName'] == $this->warehouse->warehouse_id &&
                $data['Products'][0]['ProductID'] == 'sku1' &&
                $data['Products'][0]['QtyUnitsOrdered'] == 3 &&
                $data['Products'][1]['ProductID'] == 'sku2' &&
                $data['Products'][1]['QtyUnitsOrdered'] == 2;
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), 'rest/api/PurchaseOrders/1618/receive') &&
                $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                $data['Items'][0]['ID'] == '4461' &&
                $data['Items'][0]['QtyToReceive'] == 3 &&
                $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id &&
                $data['Items'][1]['ID'] == '4462' &&
                $data['Items'][1]['QtyToReceive'] == 2 &&
                $data['Items'][1]['WarehouseId'] == $this->warehouse->sync_id;
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), 'PurchaseOrders/Serials?id=1618') &&
                $request->method() == 'POST' &&
                $data['PoSerialNumbers'][0]['ReceivingID'] == '4070' &&
                $data['PoSerialNumbers'][0]['ProductID'] == 'sku1' &&
                $data['PoSerialNumbers'][0]['SerialNumbers'][0]['SerialNumber'] == '111111' &&
                $data['PoSerialNumbers'][1]['ReceivingID'] == '4069' &&
                $data['PoSerialNumbers'][1]['ProductID'] == 'sku2' &&
                $data['PoSerialNumbers'][1]['SerialNumbers'][0]['SerialNumber'] == '222222';
        });

        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);

        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario:
     *  Given there is a receipt that needs to be synced. But this recipt was created before 2024-03-18
     *  We need to ensure that it is not updated on sellercloud
     */
    public function testItemsWithOldDateAreNotSynced()
    {
        // Arrange data
        $this->arrangeData();
        // receipts with dates less than Config('sellercloud.receiptsCreatedFromDate') should not be tested
        $this->receipt->created_at = "2024-03-18";
        $this->receipt->update();

        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // create PO
            ->push(['Id' => '1618'], 200);

        // Act
        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertNotSent(function (Request $request) {
            return Str::contains($request->url(), '/PurchaseOrders');
        });

        $this->assertDatabaseMissing('synchronize_logs', ['entity_id' => $this->receipt->id]);
    }

    /**
     * Scenario:
     *  Given there is a receipt that needs to be synced.
     *  We need to ensure that if receipt warehouse was Seaford
     *  and user bin is set in the user profile
     *  then WarehouseBinId is provided during creation of
     *  the receiving session
     */
    public function testCreateWithUserBinId()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();
        // Change to seaford warehouse. Because only for seaford warehouse bins are enforced
        $this->warehouse->sync_id = config('sellercloud.warehouseWithBin');
        $this->warehouse->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // create PO
            ->push(['Id' => '1618'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/create/GetPurchaseOrderMock.php', 200)
            // create receiving session
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/create/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), 'rest/api/PurchaseOrders/1618/receive') &&
                $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                $data['Items'][0]['ID'] == '4461' &&
                $data['Items'][0]['QtyToReceive'] == 3 &&
                $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id &&
                $data['Items'][0]['WarehouseBinId'] == 13 && // the same as mentioned for creator creator
                $data['Items'][1]['ID'] == '4462' &&
                $data['Items'][1]['QtyToReceive'] == 2 &&
                $data['Items'][1]['WarehouseId'] == $this->warehouse->sync_id &&
                $data['Items'][1]['WarehouseBinId'] == 13; // the same as mentioned for creator creator
        });


        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);

        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario:
     *  Given there is a receipt that needs to be synced.
     *  We need to ensure that if receipt warehouse was Seaford
     *  and user bin is Not set in user profile
     *  then default WarehouseBinId from config is provided during creation of
     *  the receiving session
     */
    public function testCreateWithDefaultBinId()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();
        // Change to seaford warehouse. Because only for seaford warehouse bins are enforced
        $this->warehouse->sync_id = config('sellercloud.warehouseWithBin');
        $this->warehouse->update();

        // set user bin id to null in order default bin id to be used
        $this->creator->warehouse_bin_id = null;
        $this->creator->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // create PO
            ->push(['Id' => '1618'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/create/GetPurchaseOrderMock.php', 200)
            // create receiving session
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/create/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), 'rest/api/PurchaseOrders/1618/receive') &&
                $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                $data['Items'][0]['ID'] == '4461' &&
                $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id &&
                // the same as default bin id
                $data['Items'][0]['WarehouseBinId'] == config('sellercloud.warehouseBinId') &&
                $data['Items'][1]['ID'] == '4462' &&
                $data['Items'][1]['WarehouseId'] == $this->warehouse->sync_id &&
                // the same as default bin id
                $data['Items'][1]['WarehouseBinId'] == config('sellercloud.warehouseBinId');
        });
    }


    /**
     * Scenario:
     *  Given there is a receipt that needs to be synced.
     *  If recipt item of such receipt has zero received quantity then
     *  and user bin is set in the user profile
     *  then WarehouseBinId is provided during creation of
     *  the receiving session
     */
    public function testCreateWithOneItemThatHasZeroReceivedQuantity()
    {
        // Arrange data
        // We need to create wholesaler with certain ID because all invoices from sellrcloud are assigned to one seller
        $this->arrangeData();
        $this->receiptItem2->received_qty = 0;
        $this->receiptItem2->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // create PO
            ->push(['Id' => '1618'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/create/GetPurchaseOrderMockWithOneItem.php', 200)
            // create receiving session
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/create/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), '/PurchaseOrders') &&
                isset($data['ShippingAddress']) &&
                $data['ShippingAddress']['FirstName'] == $this->warehouse->warehouse_id &&
                $data['Products'][0]['ProductID'] == 'sku1' &&
                $data['Products'][0]['QtyUnitsOrdered'] == 3 &&
                (count($data['Products']) == 1); // assert that only one product was sent
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return Str::contains($request->url(), 'rest/api/PurchaseOrders/1618/receive') &&
                $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                $data['Items'][0]['ID'] == '4461' &&
                $data['Items'][0]['QtyToReceive'] == 3 &&
                $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id &&
                (count($data['Items']) == 1);// assert that only one product was sent
        });

        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);

        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario:
     * Given we updated receipt in PM and added some new items to it
     * we need to make sure that:
     * 1) new PO receiving was created with the quantity of the provided item
     * 2) new serial numbers are added to this item
     *
     * NOTE: we are not able to make deletion of items or decreasing of the item quantity
     * because of the sellercloud api doest not have such endpoints
     */
    public function testUpdateAddItem()
    {
        // Arrange data
        $this->arrangeData();
        $this->receipt->update(['sync_id' => 1618]);
        $item3 = Item::factory()->create(['sync_id' => 'sku3', 'sellercloud_serial_required' => true]);
        ReceiptItem::factory()->create([
            'receipt_id' => $this->receipt->id,
            'item_id' => $item3->id,
            'received_qty' => 2,
        ]);
        $serial3 = Serial::factory()->create(['item_id' => $item3->id, 'serial' => '333333']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial3->id, 'receipt_id' => $this->receipt->id]);
        $serial4 = Serial::factory()->create(['item_id' => $item3->id, 'serial' => '444444']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial4->id, 'receipt_id' => $this->receipt->id]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderMock.php', 200)
            // add new Item
            ->push([], 200)
            // update existing Items
            ->push([], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderAfterAddItemMock.php', 200)
            // create receiving session for new item
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/update/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return $request->url() == Str::contains($request->url(), 'PurchaseOrders/1618/items') &&
                $request->method() == "POST" &&
                $data[0]['ProductID'] == 'sku3' &&
                $data[0]['QtyUnitsOrdered'] == 2;
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();
            return Str::contains($request->url(), 'PurchaseOrders/1618/receive') &&
                $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                $data['Items'][0]['ID'] == '4463' && // PO item id
                $data['Items'][0]['QtyToReceive'] == 2 &&
                $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id;
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();
            return Str::contains($request->url(), 'PurchaseOrders/Serials?id=1618') &&
                $request->method() == 'POST' &&
                $data['PoSerialNumbers'][0]['ReceivingID'] == '4071' &&
                $data['PoSerialNumbers'][0]['ProductID'] == 'sku3' &&
                $data['PoSerialNumbers'][0]['SerialNumbers'][0]['SerialNumber'] == '333333' &&
                $data['PoSerialNumbers'][0]['SerialNumbers'][1]['SerialNumber'] == '444444';
        });

        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }


    /**
     * Scenario:
     * Given we updated receipt in PM and added some new items to it
     * we need to make sure that:
     * when we add a new receipt item with zero quantity this item
     * is not added to PO and receiving session for it is not created
     */
    public function testUpdateAddItemWithZeroReceivedQuantity()
    {
        // Arrange data
        $this->arrangeData();
        $this->receipt->update(['sync_id' => 1618]);
        $item3 = Item::factory()->create(['sync_id' => 'sku3', 'sellercloud_serial_required' => true]);
        ReceiptItem::factory()->create([
            'receipt_id' => $this->receipt->id,
            'item_id' => $item3->id,
            'received_qty' => 0,
        ]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderMock.php', 200)
            // update existing Items
            ->push([], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderAfterAddZeroItemMock.php', 200)
            // create receiving session is not needed so it is skipped
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/update/GetCurrentSerialsMock.php', 200);
        // create serials is not needed so the request is skipped

        (new ReceiptSyncService())->sync();

        // Assert that request for creating new receipt item was not sent
        Http::assertNotSent(function (Request $request) {
            return $request->url() == Str::contains($request->url(), 'PurchaseOrders/1618/items') &&
                $request->method() == "POST";
        });

        // Assert that receiving session was not created for this item
        Http::assertNotSent(function (Request $request) {
            return Str::contains($request->url(), 'PurchaseOrders/1618/receive');
        });

        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }


    /**
     * Scenario:
     * Given we updated receipt in PM and added some new items with sellercloud_serial_required=false to it
     * we need to make sure that:
     * 2) serial numbers are not added to this item because of sellercloud_serial_required
     *
     * NOTE: we are not able to make deletion of items or decreasing of the item quantity
     * because of the sellercloud api doest not have such endpoints
     */
    public function testUpdateAddItemWithoutSerialRequired()
    {
        // Arrange data
        $this->arrangeData();
        $this->receipt->update(['sync_id' => 1618]);
        // Important we must set 'sellercloud_serial_required' to be able to check that serials are not sent
        $item3 = Item::factory()->create(['sync_id' => 'sku3', 'sellercloud_serial_required' => false]);
        ReceiptItem::factory()->create([
            'receipt_id' => $this->receipt->id,
            'item_id' => $item3->id,
            'received_qty' => 2,
        ]);
        $serial3 = Serial::factory()->create(['item_id' => $item3->id, 'serial' => '333333']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial3->id, 'receipt_id' => $this->receipt->id]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderMock.php', 200)
            // add new Item
            ->push([], 200)
            // update existing Items
            ->push([], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/update/GetPurchaseOrderAfterAddItemMock.php', 200)
            // create receiving session for new item
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/update/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);

        (new ReceiptSyncService())->sync();

        // Assert
        // check that serials are not created
        Http::assertNotSent(function (Request $request) {
            return Str::contains($request->url(), 'PurchaseOrders/Serials?id=1618') &&
                $request->method() == 'POST';
        });

        $this->receipt->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        $this->assertEquals('1618', $this->receipt->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario:
     * Given we updated receipt in PM and we increased quantity of the item
     * we need to make sure that:
     * 1) new PO was created with the quantity of the (new quantity - old quantity)
     * 2) new serial numbers are added to this item if there were possible empty slots to do that
     *
     * NOTE: we are not able to make deletion of items or decreasing of the item quantity
     * because of the sellercloud api doest not have such endpoints. Deletion or changing serials is also not possible
     */
    public function testUpdateChangeItemQuantity()
    {
        // Arrange data
        $this->arrangeData();
        $this->receipt->update(['sync_id' => 1618]);
        $receiptItem = ReceiptItem::where(['item_id' => $this->item1->id, 'receipt_id' => $this->receipt->id])->first();
        $receiptItem->update(['received_qty' => 4]);
        $serial3 = Serial::factory()->create(['item_id' => $this->item1->id, 'serial' => '333333']);
        SerialHistory::factory()
            ->create(['serial_id' => $serial3->id, 'receipt_id' => $this->receipt->id]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetPurchaseOrderMock.php', 200)
            // update existing Items
            ->push([], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetPurchaseOrderAfterQuantityChange.php', 200)
            // create receiving session for new item
            ->push([], 200)
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetCurrentSerialsMock.php', 200)
            // create serials
            ->push([], 200);


        (new ReceiptSyncService())->sync();

        // Assert
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        Http::assertSent(function (Request $request) {
            if (Str::contains($request->url(), 'PurchaseOrders/1618/items') &&
                $request->method() == "PUT") {
                $data = $request->data();
                return $data['Items'][0]['ID'] == 4461 &&
                    $data['Items'][0]['QtyUnitsOrdered'] == 4 &&
                    $data['Items'][1]['ID'] == 4462 &&
                    $data['Items'][1]['QtyUnitsOrdered'] == 2;
            }
            return false;
        });

        Http::assertSent(function (Request $request) {
            if (Str::contains($request->url(), 'PurchaseOrders/1618/receive')) {
                $data = $request->data();
                return $data['ReceiveInvoiceNumber'] == 'Receipt ' . $this->receipt->id &&
                    $data['Items'][0]['ID'] == '4461' && // PO item id
                    $data['Items'][0]['QtyToReceive'] == 1 &&
                    $data['Items'][0]['WarehouseId'] == $this->warehouse->sync_id;
            }
            return false;
        });

        Http::assertSent(function (Request $request) {
            $data = $request->data();
            return Str::contains($request->url(), '/PurchaseOrders/Serials?id=1618') &&
                $request->method() == 'POST' &&
                $data['PoSerialNumbers'][0]['ReceivingID'] == '4070' &&
                $data['PoSerialNumbers'][0]['ProductID'] == 'sku1' &&
                $data['PoSerialNumbers'][0]['SerialNumbers'][0]['SerialNumber'] == '333333';
        });

        $this->receipt->refresh();
        $this->assertEquals('1618', $this->receipt->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario:
     * Given we updated receipt in PM and we increased quantity of the item
     * we need to make sure that if received item quantity is decreased
     * then this item is not send in put request
     * sync is still successfull
     */
    public function testUpdateChangeItemToLessQuantity()
    {
        // Arrange data
        $this->arrangeData();
        $this->receipt->update(['sync_id' => 1618]); // to emulate that it was already synced
        $this->receiptItem1->update(['received_qty' => 2]); // less then it was before

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            // get PO by id
            ->push(require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetPurchaseOrderMock.php', 200)
            // update existing Items
            ->push([], 200)
            // get PO by id
            ->push(
                require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetPurchaseOrderAfterLessQuantityItemMock.php',
                200
            )
            // create receiving session for new item is skipped
            // get current serials
            ->push(require __DIR__ . '/Mock/Receipt/updateChangeQuantity/GetCurrentSerialsMock.php', 200);
        // create serials is skipped


        (new ReceiptSyncService())->sync();

        // Assert
        $logItem = SynchronizeLog::where(['entity_id' => $this->receipt->id])->first();
        // check that only item with bigger or equal quantity is sent
        Http::assertSent(function (Request $request) {
            if (Str::contains($request->url(), 'PurchaseOrders/1618/items') &&
                $request->method() == "PUT") {
                $data = $request->data();
                return $data['Items'][0]['ID'] == 4462 &&
                    $data['Items'][0]['QtyUnitsOrdered'] == 2
                    && count($data['Items']) == 1;
            }
            return false;
        });

        Http::assertNotSent(function (Request $request) {
            return Str::contains($request->url(), 'PurchaseOrders/1618/receive');
        });

        $this->receipt->refresh();
        $this->assertEquals('1618', $this->receipt->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->receipt->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }
}
