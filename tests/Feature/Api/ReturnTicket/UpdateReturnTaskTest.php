<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Auth\User;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdateReturnTaskTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $returnTask = 0;

    public function getMethod(): string
    {
        return self::METHOD_PUT;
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
    public function testUpdateItemSuccess()
    {
        $this->initUser();
        /** @var ReturnTask $returnTask */
        $returnTask = ReturnTask::factory()->create();
        ReturnTaskItem::factory()->create(
            [
                'return_task_id' => $returnTask->id,
                'item_id' => ItemTableSeeder::ITEM_1,
                'type' => ReturnTaskItem::TYPE_DAMAGE,
                'quantity' => 1
            ]
        );
        $this->returnTask = $returnTask->id;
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
    public function testUpdateRmaSuccess()
    {
        $this->initUser();
        /** @var ReturnTask $returnTask */

        foreach ($this->getProviderData('successRma') as $data) {
            $this->returnTask = $data ['returnTask'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $returnTask = ReturnTask::query()->firstOrFail();
        // return task should be in the ready state in order to check validations related to active or inactive items
        $returnTask->update(['status' => ReturnTask::STATUS_READY]);
        $this->returnTask = $returnTask->id;
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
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
