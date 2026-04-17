<?php

namespace Feature\Api\BoxType;

use App\Models\Auth\User;
use App\Models\BoxType\BoxType;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListBoxTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    protected function getUrl(): string
    {
        return '/box-type';
    }

    public function testListSuccess()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        $boxType = BoxType::factory()->create();

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id));

        // assert
        $response->assertStatus(200);
        $response->assertJson(fn(AssertableJson $json) => $json->whereAllType([
            'code' => 'integer',
            'status' => 'string',
            'message' => 'string',
            'result.0.id' => 'integer',
            'result.0.name' => 'string',
            'result.0.length' => 'integer|double',
            'result.0.width' => 'integer|double',
            'result.0.height' => 'integer|double',
            'result.0.createdAt' => 'integer',
            'result.0.updatedAt' => 'integer',
            '_meta.pagination.totalCount' => 'integer|double',
            '_meta.pagination.pageCount' => 'integer',
            '_meta.pagination.currentPage' => 'integer',
            '_meta.pagination.perPage' => 'integer',
        ]));
    }

    public function testPagination()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        BoxType::factory()->create(['name' => 'hello1']);
        BoxType::factory()->create(['name' => 'test1']);

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl(), ['perPage' => 1]);

        // assert
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 2,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 1
            ]
        );
        $response->assertJsonFragment(['name' => 'hello1',]);
        $response->assertJsonMissing(['name' => 'test1']);


        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 1]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 2,
                'pageCount' => 2,
                'currentPage' => 2,
                'perPage' => 1
            ]
        );
        $response->assertJsonMissing(['name' => 'hello1',]);
        $response->assertJsonFragment(['name' => 'test1']);
    }

    public function testSorting()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        BoxType::factory()->create(['name' => 'hello1', 'created_at'=> strtotime("2023-02-03")]);
        BoxType::factory()->create(['name' => 'test1', 'created_at'=> strtotime("2023-02-02")]);

        // check sort by name asc and desc
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => 'name', 'perPage' => 1]);
        $response->assertJsonFragment(['name' => 'hello1',]);
        $response->assertJsonMissing(['name' => 'test1']);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => '-name', 'perPage' => 1]);
        $response->assertJsonFragment(['name' => 'test1']);
        $response->assertJsonMissing(['name' => 'hello1',]);

        // check sort by createdAt asc and desc
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => 'createdAt', 'perPage' => 1]);
        $response->assertJsonFragment(['name' => 'test1']);
        $response->assertJsonMissing(['name' => 'hello1']);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => '-createdAt', 'perPage' => 1]);
        $response->assertJsonFragment(['name' => 'hello1']);
        $response->assertJsonMissing(['name' => 'test1',]);
    }

    public function testSearch()
    {
        // arrange data
        $user = User::factory()->admin()->create();
        BoxType::factory()->create(['name' => 'hello1']);
        BoxType::factory()->create(['name' => 'test1']);

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'hel']);

        // assert
        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'hello1']);
        $response->assertJsonMissing(['name' => 'test1']);
    }

    public function testAccessAllowed()
    {
        $this->assertRolesAllowed([User::ROLE_MANAGER, User::ROLE_MANAGER], $this->getUrl());
    }

    public function testAccessForbidden()
    {
        $this->assertRolesForbidden([User::ROLE_RECEIVER, User::ROLE_BUYER], $this->getUrl());
    }

    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
