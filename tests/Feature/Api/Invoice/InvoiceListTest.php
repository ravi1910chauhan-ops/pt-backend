<?php

namespace Tests\Feature\Api\Invoice;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Profile\UserProfile;
use Database\Seeders\InvoiceTableSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class InvoiceListTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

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
        return '/invoice';
    }

    public function testGetListSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);

        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('list') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);

        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);


        $response = $this->send($this->getMethod(), $this->getUrl(), ['perPage'=>1]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 5,
                'pageCount' => 5,
                'currentPage' => 1,
                'perPage' => 1
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage'=>2]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 5,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 2
            ]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);

        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        Invoice::factory()->count(10)->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'itemsCount', '-itemsCount', 'itemsQuantity', '-itemsQuantity',
            'total', '-total', 'dueDate', '-dueDate', 'sellercloudNumber', '-sellercloudNumber', 'status', '-status',
            'notes', '-notes', 'createdAt', '-createdAt'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);

        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $user1 = User::factory([
            'uid' => 111,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 222,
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

        /** @var Item $item */
        $item1 = Item::factory(
            [
                'upc' => '123456789012',
                'sku' => 'sku1'
            ]
        )->create();

        $item2 = Item::factory(
            [
                'upc' => '123789345674',
                'sku' => 'sku2'
            ]
        )->create();

        $invoice1 = Invoice::factory(['id' => 999, 'buyer_id'=>$user1->id])->create();
        $invoice2 = Invoice::factory(['id' => 888, 'buyer_id'=>$user2->id])->create();

        InvoiceItem::factory([
            'invoice_id' => $invoice1->id,
            'item_id' => $item1->id
        ])->create();
        InvoiceItem::factory([
            'invoice_id' => $invoice2->id,
            'item_id' => $item2->id
        ])->create();

        //full match search by invoice id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '999']);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '888']);
        $response->assertJsonFragment(['id' => $invoice2->id]);
        $response->assertJsonMissing(['result.*.id' => $invoice1->id]);

        //partial match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '123']);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonFragment(['id' => $invoice2->id]);

        //full match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '123456789012']);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '123789345674']);
        $response->assertJsonFragment(['id' => $invoice2->id]);
        $response->assertJsonMissing(['result.*.id' => $invoice1->id]);

        //partial match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'sku']);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonFragment(['id' => $invoice2->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'sku1']);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'sku2']);
        $response->assertJsonFragment(['id' => $invoice2->id]);
        $response->assertJsonMissing(['result.*.id' => $invoice1->id]);

        //full match search by first_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);

        //full match search by last_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $invoice2->id]);
        $response->assertJsonMissing(['id' => $invoice1->id]);

        //full match search by business_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);

       // full match search by user_id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user2->uid]);
        $response->assertJsonFragment(['id' => $invoice2->id]);
        $response->assertJsonMissing(['id' => $invoice1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $invoice1->id]);
        $response->assertJsonMissing(['id' => $invoice2->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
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
