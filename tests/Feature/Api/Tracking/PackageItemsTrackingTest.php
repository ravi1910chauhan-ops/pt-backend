<?php

namespace Tests\Feature\Api\Tracking;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Receipt\CreateReceiptService;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class PackageItemsTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/tracking-number/' . $this->itemId . '/package-item';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($user);
    }

    private function initReceipt()
    {
        $this->seed(WarehouseTableSeeder::class);

        /** @var TrackingNumber $tracking */
        $tracking = TrackingNumber::factory()->create(['buyer_id' => UsersTableSeeder::USER_BUYER, 'created_by' => UsersTableSeeder::USER_BUYER]);

        /** @var User $receiver */
        $receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->first();

        /** @var Item $item */
        $item = Item::factory(
            [
                'upc' => '123456789012',
                'title' => 'New title',
                'sku' => 'New-sku',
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

        (new CreateReceiptService())->create(
            [
                "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
                "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
                "overrideNoTracking" => false,
                "trackingNumbers" => [
                    $tracking->id
                ],
                "overrideNoBuyer" => false,
                "buyerId" => UsersTableSeeder::USER_BUYER,
                "overrideNoItems" => false,
                "items" => [
                    [
                        "itemId" => $item->id,
                        "quantity" => 1,
                        "cost" => 25,
                        "commission" => 25,
                        "serials" => [
                            $serial->id, $serial2->id
                        ]
                    ]
                ],
            ],
            $receiver
        );

        $this->itemId = $tracking->id;
    }

    private function sendRequest()
    {
        return $this->send($this->getMethod(), $this->getUrl());
    }

    /** @test */
    public function testPackageItemsSuccess()
    {
        $this->initUser();
        $this->initReceipt();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest();
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testNotFoundValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $this->itemId = $data['request']['id'];
            $response = $this->sendRequest();
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->itemId = 1;
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;

        $response = $this->sendRequest();
        $response->assertStatus(401);
    }
}
