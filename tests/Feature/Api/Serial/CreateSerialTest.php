<?php

namespace Tests\Feature\Api\Serial;

use App\Helpers\RandomHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class CreateSerialTest extends ApiTestCase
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
        return '/serial';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->firstOrFail();
    }

    private function create($dataProvider)
    {

        foreach ($this->getProviderData($dataProvider) as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testCreateSuccess()
    {
        $this->initUser();
        $this->loginUser($this->admin);
        $this->create('success');
    }

    /** @test */
    public function testCreateSuccessReceiver()
    {
        $this->initUser();
        $this->loginUser($this->receiver);
        $this->create('successReceiver');
    }

    /** @test */
    public function testValidation()
    {
        $this->initUser();
        $this->loginUser($this->admin);
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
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
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testAccessForbiddenReceiver()
    {
        $this->initUser();
        $this->loginUser($this->receiver);
        $item = Item::where('id', ItemTableSeeder::ITEM_7)->first();

        $response = $this->send($this->getMethod(), $this->getUrl(), [
            'serialCode' => $serial = RandomHelper::generateSerial($item->required_serial_length),
            'sku' => $item->sku,]);
        $response->assertStatus(403);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
