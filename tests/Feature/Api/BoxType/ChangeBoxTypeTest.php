<?php

namespace Feature\Api\BoxType;

use App\Models\Auth\User;
use App\Models\BoxType\BoxType;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ChangeBoxTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $boxTypeId;

    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    protected function getUrl(int $boxTypeId): string
    {
        return '/box-type/' . $boxTypeId;
    }

    /** @test */
    public function testSuccess()
    {
        // arrange data
        $user = User::factory()->create();
        $boxType = BoxType::factory()->create();

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id), [
            "name" => 'new box type',
            "length" => 1.11,
            "width" => 2.22,
            "height" => 3.33    
        ]);

        // assert
        $response->assertStatus(200);
        $response->assertJson(fn(AssertableJson $json) => $json->whereAllType([
            'code' => 'integer',
            'status' => 'string',
            'message' => 'string',
            'result.id' => 'integer',
            'result.name' => 'string',
            'result.length' => 'double',
            'result.width' => 'double',
            'result.height' => 'double',
            'result.createdAt' => 'integer',
            'result.updatedAt' => 'integer',
        ]));

        $response->assertJsonFragment([
            'id' => $boxType->id,
            'name' => 'new box type',
            "length" => 1.11,
            "width" => 2.22,
            "height" => 3.33
        ]);
    }

    /** @test */
    public function testValidation()
    {
        // arrange data
        $user = User::factory()->create();
        $boxType = BoxType::factory()->create(['name' => 'box1']);
        BoxType::factory()->create(['name' => 'test12345678']);

        // act
        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl($boxType->id), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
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
