<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Services\Sellercloud\SyncStatus;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CreateItemTest extends ApiTestCase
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
        return '/item';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testCreateSuccess()
    {
        $this->initUser();

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    public function testAfterCreationItemIsMarkedtoBeSynced()
    {
        $this->initUser();

        $response = $this->send(
            $this->getMethod(),
            $this->getUrl(),
            [
                'title' => 'New title',
                'sku' => 'New-sku'
            ]
        );
        $response->assertStatus(201);

        $item = Item::where(['sku' => 'New-sku'])->first();
        $this->assertEquals(true, $item->sync);
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $item->sync_status);
        $this->assertEquals(SyncStatus::SYNC_REQUIRED, $item->sync_images_status);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
