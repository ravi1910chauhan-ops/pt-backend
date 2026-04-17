<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ViewItemTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/item/' . $this->itemId;
    }

    /** @test */
    public function testViewSuccess()
    {
        $user = User::factory()->admin()->create();
        $item = Item::factory()->create();

        $this->loginUser($user);
        $this->itemId = $item->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        /** @var User $user */
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->itemId = 9999;
        $this->send($this->getMethod(), $this->getUrl())->assertStatus(404);
    }

    /**
     *  hasReceipts and hasInvoices fields are needed for frontend to be
     *  able to define whether it need to block serial_requried_lenght_or_not
     */
    public function testHasReceiptAndHasInvoiceFlags()
    {
        // arrange
        $user = User::factory()->admin()->create();
        $item = Item::factory()->create();
        Receipt::factory()->create();
        ReceiptItem::factory()->create(['item_id' => $item->id]);

        // act
        $this->loginUser($user);
        $this->itemId = $item->id;
        $response = $this->send($this->getMethod(), $this->getUrl());

        // assert
        $response->assertStatus(200);
        $this->assertTrue($response['result']['hasReceipts']);
        $this->assertFalse($response['result']['hasInvoices']);
    }


    /** @test */
    public function testAccessForbidden()
    {
        $this->itemId = 1;
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
