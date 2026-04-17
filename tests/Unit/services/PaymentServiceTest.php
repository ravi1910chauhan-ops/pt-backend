<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Payment\PaymentService;
use App\Services\Receipt\CreateReceiptService;
use App\Services\Transaction\TransactionRewardsService;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;


class PaymentServiceTest extends TestCase
{
    /**
     * @throws Throwable
     */
    public function testCreate()
    {
        $this->seed();
        $user = User::where('id', UsersTableSeeder::USER_BUYER)->first();
        $receipt = (new CreateReceiptService())->create($this->prepareData(), $user);
        $tracking = TrackingNumber::first();
        $reward = (new TransactionRewardsService())->create($receipt->id, $user->id, 10, $tracking->id);

        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();
        $result = (new PaymentService())->create($this->preparePaymentData($user, $receipt), $user);

        $this->assertEquals(true, $result instanceof Payment);
    }

    /**
     * @throws Throwable
     */
    public function testUpdate()
    {
        $this->seed();
        $user = User::where('id', UsersTableSeeder::USER_BUYER)->first();
        $receipt = (new CreateReceiptService())->create($this->prepareData(), $user);
        $tracking = TrackingNumber::first();
        $reward = (new TransactionRewardsService())->create($receipt->id, $user->id, 10, $tracking->id);

        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();
        $model = (new PaymentService())->create($this->preparePaymentData($user, $receipt), $user);
        $result = (new PaymentService())->update($model, $this->preparePaymentData($user, $receipt));

        $this->assertEquals(true, $result instanceof Payment);
    }

    /**
     * @param User $user
     * @param Receipt $receipt
     * @return array
     */
    public function preparePaymentData(User $user, Receipt $receipt): array
    {
        return [
            'userId' => $user->uid,
            'type' => Payment::TYPE_ACH,
            'receiptId' => $receipt->id,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 1,
            'address' => 'test',
            'city' => 'test',
            'state' => 'AL',
            'zip' => 12345,
            'echeckEmail' => 'test@nosend.net',
            'payToFullName' => 'test',
            'memo' => 'test',
            'achNumber' => 'test',
            'routingNumber' => 'test',
            'achType' => Payment::ACH_TYPE_CHECKING,
            'achFullName' => 'test',
            'notes' => 'test',
        ];
    }

    /**
     * @return array
     */
    private function prepareData(): array
    {
        /** @var Warehouse $warehouse */
        $warehouse = Warehouse::factory(
            [
                'warehouse_id' => 'Test'
            ]
        )->create();

        /** @var Item $item */
        $item = Item::factory(
            [
                'upc' => $upcItem = '123456789012',
                'title' => $titleItem = 'New title',
                'sku' => $scuItem = 'New-sku',
            ]
        )->create();

        /** @var Serial $serial */
        $serial = Serial::factory(
            [
                'item_id' => $item->id,
                'is_used' => false
            ]
        )->create();

        /** @var Serial $serial2 */
        $serial2 = Serial::factory(
            [
                'item_id' => $item->id,
                'is_used' => false
            ]
        )->create();

        /** @var TrackingNumber $tracking */
        $tracking = TrackingNumber::factory()->create(['created_by' => UsersTableSeeder::USER_BUYER]);

        /** @var User $user */
        $user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->first();

        return [
            "step" => 5,
            "warehouseId" => $warehouse->id,
            "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
            "overrideNoTracking" => false,
            "trackingNumbers" => [
                $tracking->id
            ],
            "overrideNoBuyer" => false,
            "buyerId" => $user->id,
            "overrideNoItems" => false,
            "items" => [
                [
                    "itemId" => $item->id,
                    "quantity" => 1,
                    "cost" => 25,
                    "commission" => 25,
                    "serials" => [
                        $serial->id,
                        $serial2->id
                    ]
                ]
            ],
        ];
    }
}
