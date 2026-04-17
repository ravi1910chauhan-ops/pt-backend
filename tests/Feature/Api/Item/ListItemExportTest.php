<?php

namespace Tests\Feature\Api\Item;

use App\Models\Item\Item;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListItemExportTest extends ApiTestCase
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
        return '/item/export';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest()
    {
        return $this->send($this->getMethod(), $this->getUrl());
    }

    public function testListSuccess()
    {
        $this->initUser();

        Item::factory()->count(2)->create();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest()->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

        }
    }

    public function testValidationSku()
    {
        $this->initUser();

        Item::factory()->count(2)->create();
        foreach ($this->getProviderData('validationSku') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sku' => $data['request']['sku']]);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    public function testValidationUpc()
    {
        $this->initUser();

        Item::factory()->count(2)->create();
        foreach ($this->getProviderData('validationUpc') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['upc' => $data['request']['upc']]);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    public function testValidationStatus()
    {
        $this->initUser();

        Item::factory()->count(2)->create();
        foreach ($this->getProviderData('validationStatus') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => $data['request']['status']]);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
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
        $response = $this->sendRequest();
        $response->assertStatus(401);
    }
}
