<?php

namespace Tests\Feature\Api\Item;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CheckUpcTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $valid_upc = '190198764690';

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
        return '/item/check-upc';
    }

    /** @test */
    public function testCheckUpcSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->loginUser(User::where('id', UsersTableSeeder::ADMIN2)->first());
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['upc' => $this->valid_upc]);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $this->valid_upc = $data['request']['code'];
            $response = $this->send($this->getMethod(), $this->getUrl(), ['upc' => $this->valid_upc]);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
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
        $response = $this->send($this->getMethod(), $this->getUrl(), ['upc' => $this->valid_upc]);
        $response->assertStatus(401);
    }
}
