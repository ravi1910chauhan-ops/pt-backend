<?php

namespace Feature\Api\RmaTracking;

use App\Models\Auth\User;
use App\Models\RmaTracking\RmaTrackingNumber;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ChangeRmaTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $rmaId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PATCH;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/rma/'.$this->rmaId;
    }

    /** @test */
    public function testChangeSuccess()
    {
        $user = User::factory()->admin()->create();
        $rma = RmaTrackingNumber::factory()->create();
        $this->rmaId = $rma->id;
        $this->loginUser($user);

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);

            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }


    /** @test */
    public function testValidation()
    {
        $user = User::factory()->admin()->create();
        $rma = RmaTrackingNumber::factory()->create();
        $this->rmaId = $rma->id;
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }


    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $rma = RmaTrackingNumber::factory()->create();
        $this->rmaId = $rma->id;

        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->rmaId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
