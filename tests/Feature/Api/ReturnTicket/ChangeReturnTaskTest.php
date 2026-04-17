<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Auth\User;
use App\Models\ReturnTask\ReturnTask;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ChangeReturnTaskTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $returnTask = 0;

    public function getMethod():string
    {
        return self::METHOD_PATCH;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/return-task/' . $this->returnTask;
    }

    private function initUser()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    /** @test */
    public function testChangeReturnTaskSuccess()
    {
        $this->initUser();
        /** @var ReturnTask $returnTask */
        foreach ($this->getProviderData('success') as $data) {
            $this->returnTask = $data['returnTask'];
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
        $this->initUser();
        /** @var ReturnTask $returnTask */
        $returnTask = ReturnTask::factory(['status' => ReturnTask::STATUS_READY])->create();
        $this->returnTask = $returnTask->id;

        foreach ($this->getProviderData('validation') as $data) {
            echo $data['dataComment']."\n";
            $this->returnTask = $data['returnTask'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->returnTaskId = 1;
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER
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
