<?php

namespace Feature\Api\BoxType;

use App\Models\Auth\User;
use App\Models\BoxType\BoxType;
use App\Models\Item\Item;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class DeleteBoxTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_DELETE;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(int $boxTypeId): string
    {
        return '/box-type/' . $boxTypeId;
    }

    /** @test */
    public function testDeleteSuccess()
    {
        // arrange data
        $user = User::factory()->create();
        $boxType = BoxType::factory()->create();

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id), []);

        // assert
        $response->assertStatus(204);
    }

    /**
     * Scenario: Create an item and attach a box type to it.
     * If later user tries to delete the box type that was attached to item he will get an error
     */
    public function testNotAllowedToDeleteIfAttachedToItem()
    {
        // arrange data
        $user = User::factory()->create();
        $boxType = BoxType::factory()->create(['name' => 'box1']);
        $item = Item::factory()->create(['sku' => 'SAMSUNG', 'box_type_id' => $boxType->id]);

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id), []);

        // assert
        $response->assertStatus(403);
        $response->assertJsonFragment([
            'message' => 'The box type is used in the item SAMSUNG and cannot be deleted.'
        ]);
    }

    /**
     * Scenario: Create several items item and attach a box type to it.
     * If later user tries to delete the box type that was attached to several item he will get an error
     */
    public function testNotAllowedToDeleteIfAttachedToItems()
    {
        // arrange data
        $user = User::factory()->create();
        $boxType = BoxType::factory()->create(['name' => 'box1']);
        $item1 = Item::factory()->create(['box_type_id' => $boxType->id]);
        $item2 = Item::factory()->create(['box_type_id' => $boxType->id]);

        // act
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl($boxType->id), []);

        // assert
        $response->assertStatus(403);
        $response->assertJsonFragment([
            'message' => 'The box type is used in items and cannot be deleted.'
        ]);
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
