<?php
namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Receipt\CreateReceiptService;
use App\Services\Transaction\TransactionRewardsService;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class TransactionRewardsServiceTest extends TestCase
{
    public function testAll()
    {
        $this->seed();
        $data = $this->prepareData();
        $user = User::where('id', UsersTableSeeder::USER_BUYER)->first();
        $model = (new CreateReceiptService())->create($data, $user);
        $model = (new TransactionRewardsService())->create($model->id, $user->id, 10);
        $this->assertNotNull($model);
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
