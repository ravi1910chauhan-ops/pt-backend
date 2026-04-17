<?php

namespace Feature\Api\BoxType;

use App\Models\Auth\User;
use App\Models\BoxType\BoxType;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ViewBoxTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $ticketId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    protected function getUrl(int $boxTypeId): string
    {
        return '/box-type/' . $boxTypeId;
    }

    /** @test */
    public function testViewSuccess()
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
            'result.id' => 'integer',
            'result.name' => 'string',
            'result.length' => 'double|integer',
            'result.width' => 'double|integer',
            'result.height' => 'double|integer',
            'result.createdAt' => 'integer',
            'result.updatedAt' => 'integer',
        ]));
    }

    /** @test */
    public function testNotFound()
    {
        $user = User::factory()->create();

        $this->loginUser($user);
        $this->send($this->getMethod(), $this->getUrl(999))->assertStatus(404);
    }

    public function testAccessAllowed()
    {
        $boxType = BoxType::factory()->create();
        $this->assertRolesAllowed([User::ROLE_MANAGER, User::ROLE_MANAGER], $this->getUrl($boxType->id));
    }

    /** @test */
    public function testAccessForbidden()
    {
        $boxType = BoxType::factory()->create();
        $this->assertRolesForbidden([User::ROLE_RECEIVER, User::ROLE_BUYER], $this->getUrl($boxType->id));
    }

    /** @test */
    public function testUnauthorized()
    {
        $boxType = BoxType::factory()->create();
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id));
        $response->assertStatus(401);
    }
}
