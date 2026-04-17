<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Item\Item;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class BarcodeExportTest extends ApiTestCase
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
        return '/item/'.$this->itemId . '/barcode';
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $item = Item::query()->where('id', ItemTableSeeder::ITEM_1)->first();
        $this->itemId = $item->id;

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
