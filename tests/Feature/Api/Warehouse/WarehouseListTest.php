<?php

namespace Tests\Feature\Api\Warehouse;

use App\Models\Warehouse\Warehouse;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class WarehouseListTest extends ApiTestCase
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
        return '/warehouse';
    }

    public function testGetListSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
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
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        Warehouse::factory()->count(25)->create();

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
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        Warehouse::factory()->count(10)->create();

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-created_at', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'warehouseId', '-warehouseId'];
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

        $warehouse1 = Warehouse::factory(['warehouse_id' => 'test1'])->create();
        $warehouse2 = Warehouse::factory(['warehouse_id' => 'test2'])->create();

        //partial match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test']);
        $response->assertJsonFragment(['id' => $warehouse1->id]);
        $response->assertJsonFragment(['id' => $warehouse2->id]);

        //full match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test1']);
        $response->assertJsonFragment(['id' => $warehouse1->id]);
        $response->assertJsonMissing(['id' => $warehouse2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test2']);
        $response->assertJsonFragment(['id' => $warehouse2->id]);
        $response->assertJsonMissing(['id' => $warehouse1->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [UsersTableSeeder::USER_BUYER];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
