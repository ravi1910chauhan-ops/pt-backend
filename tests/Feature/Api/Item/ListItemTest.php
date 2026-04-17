<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListItemTest extends ApiTestCase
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
        return '/item';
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

    public function testListSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $warehouse = Warehouse::query()->where('id', ItemTableSeeder::ITEM_1)->firstOrFail();
        $item = Item::factory()->create();

        InventoryAdjustment::factory([
            'created_by' => $user->id,
            'warehouse_id' => $warehouse->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'cost' => 100])->count(3)->create();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

        }
    }

    public function testPagination()
    {
        $this->initUser();

        Item::factory()->count(25)->create();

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
        $this->initUser();

        $item1 = Item::factory(['created_at' => 1648816131])->create();
        $item2 = Item::factory(['created_at' => 1648816132])->create();
        $item3 = Item::factory(['created_at' => 1648816133])->create();

        $response = $this->sendRequest();
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $responseData = $responseResult['result'];
        $this->checkArraySort('-created_at', $responseResult['result']);

        //Check default sorting
        $this->assertEquals($responseData[0]['id'], $item3->id);
        $this->assertEquals($responseData[1]['id'], $item2->id);
        $this->assertEquals($responseData[2]['id'], $item1->id);

        //Check sorting by fields
        $fields = ['title', '-title', 'sku', '-sku', 'status', '-status', 'cost', '-cost', 'inventory', '-inventory'];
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
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $item1 = Item::factory(['sku' => 'test1', 'upc' => 111111111111, 'title' => 'test title1'])->create();
        $item2 = Item::factory(['sku' => 'test2', 'upc' => 111111222222, 'title' => 'test title2'])->create();

        //partial match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by sku
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test1']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => 'test2']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);

        //partial match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '111111']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by upc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '111111111111']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '222222']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);

        //partial match search by title
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonFragment(['id' => $item2->id]);

        //full match search by title
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title1']);
        $response->assertJsonFragment(['id' => $item1->id]);
        $response->assertJsonMissing(['id' => $item2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'Test title2']);
        $response->assertJsonFragment(['id' => $item2->id]);
        $response->assertJsonMissing(['id' => $item1->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->sendRequest();
        $response->assertStatus(401);
    }
}
