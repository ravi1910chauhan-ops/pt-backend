<?php

namespace Tests\Feature\Api\Receiving;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListReceivingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $valid_upc = '190198764690';

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/receiving';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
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
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest()->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testPagination()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['perPage'=>1]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 5,
                'pageCount' => 5,
                'currentPage' => 1,
                'perPage' => 1
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 2]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 5,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 2
            ]);
    }

    /** @test */
    public function testSorting()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);

        Receipt::factory()->count(10)->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'buyer', '-buyer', 'verified', '-verified', 'void', '-void', 'receiptType',
            '-receiptType', 'deliveryMethod', '-deliveryMethod', 'warehouseId', '-warehouseId', 'notes', '-notes',
            'createdAt', '-createdAt'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    /** @test */
    public function testUpcFilter()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $response = $this->send($this->getMethod(), $this->getUrl(), ['upc' => $this->valid_upc]);
        $response->assertStatus(200);
    }

    /** @test */
    public function testReceiptType()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $receiptType = Receipt::RECEIPT_TYPE_RECEIVING;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['receiptType' => $receiptType]);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testSearch()
    {
        $this->initUser();
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);

        $user1 = User::factory([
            'uid' => 999,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 888,
            'email' => 'seecondUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $profile1 = UserProfile::factory([
            'user_id' => $user1->id,
            'first_name' => 'test1',
            'last_name' => 'Car',
            'business_name' => 'First Business'
        ])->create();
        $profile2 = UserProfile::factory([
            'user_id' => $user2->id,
            'first_name' => 'Feodora',
            'last_name' => 'test2',
            'business_name' => 'Second Business'
        ])->create();

        $item1 = Item::factory(
            [
                'upc' => '11111111',
                'title' => 'Test title1',
                'sku' => 'item-sku1',
            ]
        )->create();

        $item2 = Item::factory(
            [
                'upc' => '11122222',
                'title' => 'Test title2',
                'sku' => 'item-sku2',
            ]
        )->create();

        $receipt1 = Receipt::factory()->create(
            [
                'id' => 987,
                "delivery_method" => Receipt::DELIVERY_SHIP_DIRECT,
                "no_tracking" => false,
                "no_buyer" => false,
                "buyer_id" =>  $user1->id,
                "no_items" => false
            ]);

        $receipt2 = Receipt::factory()->create(
            [
                'id' => 963,
                "delivery_method" => Receipt::DELIVERY_SHIP_DIRECT,
                "no_tracking" => false,
                "no_buyer" => false,
                "buyer_id" =>  $user2->id,
                "no_items" => false
            ]);

        ReceiptItem::factory([
            'receipt_id' => $receipt1->id,
            'item_id' => $item1->id
        ])->create();

        ReceiptItem::factory([
            'receipt_id' => $receipt2->id,
            'item_id' => $item2->id
        ])->create();

        TrackingNumber::factory([
            'tracking_number' => '123456789',
            'created_by_buyer' => $user1->uid,
            'receipt_id' => $receipt1->id,
        ])->create();
        TrackingNumber::factory([
            'tracking_number' => '1234512345',
            'created_by_buyer' => $user2->uid,
            'receipt_id' => $receipt2->id,
        ])->create();

        //full match search by receipt id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '987']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '963']);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['result.*.id' => $receipt1->id]);

        //partial match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '111']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonFragment(['id' => $receipt2->id]);

        //full match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '11111111']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '11122222']);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['result.*.id' => $receipt1->id]);

        //partial match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'item-sku']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonFragment(['id' => $receipt2->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'item-sku1']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'item-sku2']);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['result.*.id' => $receipt1->id]);

        //partial match search by TN
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '12345']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonFragment(['id' => $receipt2->id]);

        //full match search by TN
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '123456789']);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '1234512345']);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['result.*.id' => $receipt1->id]);

        //full match search by first_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        //full match search by last_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['id' => $receipt1->id]);

        //full match search by business_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);

        // full match search by user_id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user2->uid]);
        $response->assertJsonFragment(['id' => $receipt2->id]);
        $response->assertJsonMissing(['id' => $receipt1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $receipt1->id]);
        $response->assertJsonMissing(['id' => $receipt2->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
