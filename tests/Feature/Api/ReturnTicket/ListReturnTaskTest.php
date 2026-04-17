<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\Serial\Serial;
use App\Models\Ticket\Ticket;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListReturnTaskTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/return-task';
    }

    private function initUser()
    {
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest()
    {
        return $this->send($this->getMethod(), $this->getUrl());
    }

    /** @test */
    public function testListSuccess()
    {
        $user = User::factory()->admin()->create();

        $receipt = Receipt::factory()->create();
        $warehouse = Warehouse::factory()->create();
        TrackingNumber::factory()->create(['receipt_id' => $receipt->id]);
        ReturnTask::factory()->create([
            'receipt_id' => $receipt->id,
            'ticket_id' => null,
            'warehouse_id' => $warehouse->id
        ]);

        $this->loginUser($user);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest();
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testPagination()
    {
        $this->seed(DatabaseSeeder::class);
        $this->initUser();

        ReturnTask::factory()->count(25)->create();

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 27,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 27,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    /** @test */
    public function testSorting()
    {
        $this->seed(DatabaseSeeder::class);
        $this->initUser();

        ReturnTask::factory()->count(10)->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'status', '-status', 'sku', '-sku', 'warehouse', '-warehouse', 'ticketId', '-ticketId',
            'receiptId', '-receiptId', 'createdAt', '-createdAt', 'createdBy', '-createdBy'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testFilter()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $warehouse1 = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_1)->firstOrFail();
        $warehouse2 = Warehouse::query()->where('id', WarehouseTableSeeder::WAREHOUSE_2)->firstOrFail();

        $ticket = Ticket::factory()->create();

        $receipt1 = Receipt::factory([
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'no_buyer' => false,
            'created_at' => 1664977800
        ])->create();
        $receipt2 = Receipt::factory([
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_2,
            'buyer_id' => UsersTableSeeder::USER_BUYER_1,
            'no_buyer' => false,
            'created_at' => 1664977900
        ])->create();

        $tracking = TrackingNumber::factory()->create(
            [
                'buyer_id' => UsersTableSeeder::USER_BUYER,
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'receipt_id' => $receipt1->id
            ]
        );

        $returnTask1 = ReturnTask::factory()->create([
            // test is written in a bad way and check id via assertJsonFragment inside all response
            // so added id as workaround. Needed to rewrite test later
            'id' => 3000,
            'warehouse_id' => $warehouse1->id,
            'receipt_id' => $receipt1->id,
            'ticket_id' => $ticket->id,
            'status' => ReturnTask::STATUS_READY,
            'created_by' => UsersTableSeeder::ADMIN2,
            'created_at' => 1663761850
        ]);

        $returnTask2 = ReturnTask::factory()->create([
            // test is written in a bad way and check id via assertJsonFragment inside all response
            // so added id as workaround. Needed to rewrite test later
            'id' => 3001,
            'warehouse_id' => $warehouse2->id,
            'receipt_id' => $receipt2->id,
            'ticket_id' => null,
            'status' => ReturnTask::STATUS_SENT,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'created_at' => 1663761900
        ]);

        $item1 = Item::factory([
            'sku' => "sku",
            'status' => 1,
            'cost' => 10,
            'price' => 15,
            'commission' => 15,
            'upc' => "12345678",
            'asin' => "asin",
            'model' => "model",
            'brand' => 'brand',
            'serial_required' => true,
            'sync' => true,
            'inventory' => 10,
            'created_at' => 1664976180
        ])->create();
        $item2 = Item::factory([
            'sku' => "test",
            'status' => 2,
            'cost' => null,
            'price' => null,
            'commission' => 0,
            'upc' => null,
            'asin' => null,
            'model' => null,
            'brand' => null,
            'serial_required' => false,
            'sync' => false,
            'inventory' => 0,
            'created_at' => 1664976200
        ])->create();

        //Add items to first task
        ReturnTaskItem::factory([
            'return_task_id' => $returnTask1->id,
            'item_id' => $item1->id,
            'quantity' => 10,
            'type' => ReturnTaskItem::TYPE_DAMAGE
        ])->create();

        //Add items to second task
        ReturnTaskItem::factory([
            'return_task_id' => $returnTask2->id,
            'item_id' => $item2->id,
            'quantity' => 50,
            'type' => ReturnTaskItem::TYPE_WRONG
        ])->create();

        //Add RMA to return task
        RmaTrackingNumber::factory(['return_task_id' => $returnTask2])->create();

        //Add serial to item1
        Serial::factory(['item_id' => $item1->id])->create();

        //Add receipt items
        ReceiptItem::factory([
            'receipt_id' => $receipt1->id,
            'item_id' => $item1->id,
            'received_qty' => 10
        ])->create();

        //Create invoice
        $invoice = Invoice::factory()->create();

        //Add item to invoice
        InvoiceItem::factory([
            'invoice_id' => $invoice->id,
            'item_id' => $item1->id,
            'quantity' => 5
        ])->create();

        //filter by ticket
        $response = $this->send($this->getMethod(), $this->getUrl(), ['ticket' => false]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by tracking
        $response = $this->send($this->getMethod(), $this->getUrl(), ['tracking' => true]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['tracking' => false]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by RMAtracking
        $response = $this->send($this->getMethod(), $this->getUrl(), ['rmaTracking' => true]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['id' => $returnTask1->id]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by returnTaskId
        $response = $this->send($this->getMethod(), $this->getUrl(), ['returnTaskId' => $returnTask1->id]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by status
        $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => ReturnTask::STATUS_SENT]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by type
        $response = $this->send($this->getMethod(), $this->getUrl(), ['type' => ReturnTaskItem::TYPE_WRONG]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by created by
        $response = $this->send($this->getMethod(), $this->getUrl(), ['createdBy' => UsersTableSeeder::ADMIN2]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by created date
        $response = $this->send($this->getMethod(), $this->getUrl(), ['createdAt' => 1663761900]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //filter by item warehouse
        $response = $this->send($this->getMethod(), $this->getUrl(), ['warehouseIds' => $warehouse1->id]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        $response = $this
            ->send($this->getMethod(), $this->getUrl(), ['warehouseIds' => "$warehouse1->id,$warehouse2->id"]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);

        //filter by buyer
        $response = $this->send($this->getMethod(), $this->getUrl(), ['buyerId' => UsersTableSeeder::USER_BUYER_1]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //Item filters

        //filter by status
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_status' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by cost
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasCost' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasCost' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by commission
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasCommission' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasCommission' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by price
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasPrice' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasPrice' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasUpc' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasUpc' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by asin
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasAsin' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasAsin' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by model
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasModel' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasModel' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by brand
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasBrand' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasBrand' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by serial required
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_serialRequired' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_serialRequired' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by sellercloud
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_sellercloud' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_sellercloud' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by receipt
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasReceipts' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasReceipts' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by invoice
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasInvoices' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasInvoices' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by inventory
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasInventory' => 0]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_hasInventory' => 1]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //filter by created date
        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_createdAt' => '1664976170,1664976190']);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['items_createdAt' => '1664976170,1664976200']);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);

        //filter by receiving date
        $response = $this
            ->send($this->getMethod(), $this->getUrl(), ['items_receivingDate' => '1664977800,1664977850']);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        $response = $this
            ->send($this->getMethod(), $this->getUrl(), ['items_receivingDate' => '1664977850,1664977910']);
        $response->assertJsonMissing(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);
    }

    public function testSearch()
    {
        $this->seed(DatabaseSeeder::class);
        $this->initUser();

        $ticket1 = Ticket::factory(['id' => 111])->create();
        $ticket2 = Ticket::factory(['id' => 222])->create();

        $receipt1 = Receipt::factory(['id' => 333])->create();
        $receipt2 = Receipt::factory(['id' => 444])->create();

        $tracking1 = TrackingNumber::factory()->create(
            [
                'buyer_id' => UsersTableSeeder::USER_BUYER,
                'tracking_number'=> 'TR1111',
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'receipt_id' => $receipt1->id
            ]
        );

        $tracking2 = TrackingNumber::factory()->create(
            [
                'buyer_id' => UsersTableSeeder::USER_BUYER,
                'tracking_number'=> 'TR2222',
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'receipt_id' => $receipt2->id
            ]
        );

        $tracking3 = TrackingNumber::factory()->create(
            [
                'buyer_id' => UsersTableSeeder::USER_BUYER,
                'tracking_number'=> 'TR3333',
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'receipt_id' => $receipt1->id
            ]
        );

        $returnTask1 = ReturnTask::factory()->create([
            'receipt_id' => $receipt1->id,
            'ticket_id' => $ticket1->id
        ]);

        $returnTask2 = ReturnTask::factory()->create([
            'receipt_id' => $receipt2->id,
            'ticket_id' => $ticket2->id
        ]);

        $rma1 = RmaTrackingNumber::factory(['return_task_id' => $returnTask1])->create();
        $rma2 = RmaTrackingNumber::factory(['return_task_id' => $returnTask2])->create();

        //search by ticket
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $ticket1->id]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);

        //search by receipt
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $receipt2->id]);
        $response->assertJsonFragment(['id' => $returnTask2->id]);
        $response->assertJsonMissing(['id' => $returnTask1->id]);

        //search by TN
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $tracking1->tracking_number]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);
        $response->assertJsonFragment(['trackingNumber' => 'TR1111']);
        $response->assertJsonFragment(['trackingNumber' => 'TR3333']);
        $response->assertJsonMissing(['trackingNumber' => 'TR2222']);

        //search by RMA
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $rma1->tracking_number]);
        $response->assertJsonFragment(['id' => $returnTask1->id]);
        $response->assertJsonMissing(['id' => $returnTask2->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER
        ];
        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(DatabaseSeeder::class);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
