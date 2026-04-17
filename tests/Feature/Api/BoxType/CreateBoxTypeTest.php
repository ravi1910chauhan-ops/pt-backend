<?php

namespace Feature\Api\BoxType;

use App\Models\Auth\User;
use App\Models\BoxType\BoxType;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CreateBoxTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/box-type';
    }

    /** @test */
    public function testCreateSuccess()
    {
        // arrange data
        $user = User::factory()->admin()->create();

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl(), [
            "name" => 'new box type',
            "length" => 1.11,
            "width" => 2.22,
            "height" => 3.33
        ]);

        // assert
        $response->assertStatus(201);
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
        $user = User::factory()->admin()->create();
        BoxType::factory()->create(['name' => 'test12345678']);

        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    public function testAccessAllowed()
    {
        $this->assertRolesAllowed([User::ROLE_MANAGER, User::ROLE_MANAGER], $this->getUrl());
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->assertRolesForbidden([User::ROLE_RECEIVER, User::ROLE_BUYER], $this->getUrl());
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
