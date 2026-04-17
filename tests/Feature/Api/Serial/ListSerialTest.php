<?php

namespace Tests\Feature\Api\Serial;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\InvoiceTableSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListSerialTest extends ApiTestCase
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
        return '/serial';
    }

    public function testListSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $item = Item::factory(
            [
                'upc' => $upcItem = '123456789012',
                'title' => $titleItem = 'New title',
                'sku' => $scuItem = 'New-sku'
            ]
        )->create();
        $serial = Serial::factory()->create(['item_id' => $item->id, 'is_used' => true]);
        SerialHistory::factory()->create(['serial_id' => $serial->id, 'receipt_id' => null, 'invoice_id' => null]);

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        for ($i = 1; $i <= 25; $i++) {
            $serial = Serial::factory()->create();
            SerialHistory::factory()->create(['serial_id' => $serial->id]);
        }

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $serial1 = Serial::factory()->create();
        SerialHistory::factory()->create(['serial_id' => $serial1->id, 'receipt_id' => null, 'invoice_id' => 1, 'created_at' => time()-1]);

        $serial2 = Serial::factory(['created_at' => time()])->create();
        SerialHistory::factory()->create(['serial_id' => $serial2->id, 'receipt_id' => null, 'invoice_id' => 2, 'created_at' => time()]);


        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $responseResult = $responseResult['result'];

        //Check default sorting
        $this->assertEquals($responseResult[0]['id'], $serial2->id);
        $this->assertEquals($responseResult[1]['id'], $serial1->id);

        //Check sorting by fields
        $fields = ['serial', '-serial', 'sku', '-sku', 'receiptId', '-receiptId', 'invoiceId', '-invoiceId', 'buyerId',
            '-buyerId', 'createdAt', '-createdAt'];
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
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $item1 = Item::factory(
            [
                'sku' => 'first-sku',
            ])->create();

        $item2 = Item::factory(
            [
                'sku' => 'last-sku',
            ])->create();

        $serial1 = Serial::factory([
            'item_id' => $item1->id,
            'serial' => 'test1'])->create();
        SerialHistory::factory()->create(['serial_id' => $serial1->id, 'receipt_id' => null, 'invoice_id' => null]);


        $serial2 = Serial::factory([
            'item_id' => $item2->id,
            'serial' => 'test2'])->create();
        SerialHistory::factory()->create(['serial_id' => $serial2->id, 'receipt_id' => null, 'invoice_id' => null]);


        //partial match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test']);
        $response->assertJsonFragment(['id' => $serial1->id]);
        $response->assertJsonFragment(['id' => $serial2->id]);

        //full match search by serial
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $serial1->serial]);
        $response->assertJsonFragment(['id' => $serial1->id]);
        $response->assertJsonMissing(['id' => $serial2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $serial2->serial]);
        $response->assertJsonFragment(['id' => $serial2->id]);
        $response->assertJsonMissing(['id' => $serial1->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $item1->sku]);
        $response->assertJsonFragment(['id' => $serial1->id]);
        $response->assertJsonMissing(['id' => $serial2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $item2->sku]);
        $response->assertJsonFragment(['id' => $serial2->id]);
        $response->assertJsonMissing(['id' => $serial1->id]);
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
