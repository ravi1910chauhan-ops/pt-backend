<?php

namespace Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Item\Item;
use Illuminate\Support\Carbon;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class RecalculateItemTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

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
        return "/item/{$this->itemId}/recalculate-cost";
    }

    /**
     * Scenario: Given user click on the recalculate button on the Item page
     * it should recalculate item calculated_cost field and update calculated_cost_at timestamp
     */
    public function testRecalculatesSuccess()
    {
        // Arrange data
        // We are creating item without receipts and invoices in this case calculated cost should be equal to
        // costs+comission
        $knownDate = Carbon::create(2023, 10, 14, 12, 50,);
        Carbon::setTestNow($knownDate);
        $user = User::factory(['role_id' => User::ROLE_MANAGER])->create();
        $item = Item::factory(['cost' => 100.02, 'commission' => 1.01])->create();

        // Act
        $this->itemId = $item->id;
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());

        // assert results
        $response->assertStatus(201);
        $response->assertJsonFragment(
            [
                'id' => $item->id,
                'calculatedCost' => 101.03,
                'calculatedCostAt' => $knownDate->timestamp
            ]
        );
    }

    /** @test */
    public function testValidationNotFound()
    {
        // Arrange data
        /** @var User $user */
        $user = User::factory(['role_id' => User::ROLE_ADMIN])->create();

        // Act
        $this->itemId = 9999;
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());

        // Assert results
        $response->assertStatus(404);
    }

    /**
     *  Scenario: this endpoint should be allowed for Manager and Admin role (the same as update action)
     *  but denied for Receiver and buyer roles
     */
    public function testAccessForbidden()
    {
        // Arrange data
        $userReceiver = User::factory(['role_id' => User::ROLE_RECEIVER])->create();
        $userBuyer = User::factory(['role_id' => User::ROLE_BUYER])->create();
        $item = Item::factory(['cost' => 100.02, 'commission' => 1.01])->create();

        // Act and assert
        $this->itemId = $item->id;
        $this->loginUser($userBuyer);
        $this->send($this->getMethod(), $this->getUrl())->assertForbidden();

        // Act and assert
        $this->loginUser($userReceiver);
        $this->send($this->getMethod(), $this->getUrl())->assertForbidden();
    }

    /** @test */
    public function testUnauthorized()
    {
        // arrange data
        $item = Item::factory()->create();

        // Act
        $this->itemId = $item->id;
        $response = $this->send($this->getMethod(), $this->getUrl());

        // Assert
        $response->assertStatus(401);
    }
}
