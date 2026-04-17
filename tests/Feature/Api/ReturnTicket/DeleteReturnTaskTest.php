<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class DeleteReturnTaskTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $returnTask = 0;

    public function getMethod():string
    {
        return self::METHOD_DELETE;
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

    private function sendRequest(array $request)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $request);
    }

    /** @test */
    public function testDeleteSuccess()
    {
        $this->initUser();
        /** @var ReturnTask $returnTask */
        $returnTask = ReturnTask::factory()->create();
        $this->returnTask = $returnTask->id;
        foreach ($this->getProviderData('success') as $data) {
            $this->sendRequest($data['request'])->assertStatus(204);
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        $this->initUser();
        foreach ($this->getProviderData('notFound') as $data) {
            $this->historyId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $returnTask = ReturnTask::factory()->create();
        $this->returnTask = $returnTask->id;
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
