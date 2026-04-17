<?php

namespace Tests\Feature\Api\Sellercloud;

use App\Models\Auth\User;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class SellercloudSyncTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/sellercloud/sync';
    }

    public function testSync()
    {
        // arrange data
        $admin = User::factory()->admin()->create();

        // act
        $this->loginUser($admin);

        // mock reuests for invoice sync
        Http::fakeSequence()
            ->push(['access_token' => 'someFakeToken', '.expires' => '2029-09-09 00:00:00'], 200)
            ->push(['Items' => [], 'TotalResults' => 0], 200) // return empty invoices
            ->push(['Items' => [], 'TotalResults' => 0], 200); // return empty invoices for cancelled

        $entityTypes = [
            SynchronizeLog::ENTITY_TYPE_ITEM,
            SynchronizeLog::ENTITY_TYPE_RECEIPT,
            SynchronizeLog::ENTITY_TYPE_INVOICE,
        ];

        foreach ($entityTypes as $entityType) {
            $response = $this->send(self::METHOD_POST, $this->getUrl(), [
                'entityType' => $entityType,
            ]);

            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType([
                    'code' => 'integer',
                    'status' => 'string',
                    'message' => 'string',
                    'result.message' => 'string',
                ]));
        }
    }

    public function testValidation()
    {
        // arrange data
        $admin = User::factory()->admin()->create();

        // act
        $this->loginUser($admin);

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /**
     * Test that if sync command is already running then it is not allowed
     * to run another one until it is ended
     */
    public function testSyncIfAlreadyRunning()
    {
        // arrange data
        $admin = User::factory()->admin()->create();

        // act
        $this->loginUser($admin);
        SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_ITEM,
            'status' => SynchronizeTask::STATUS_IN_PROCESS,
            'created_at' => time(),
            'updated_at' => time()
        ]);
        $response = $this->send(self::METHOD_POST, $this->getUrl(), [
            'entityType' => SynchronizeLog::ENTITY_TYPE_ITEM,
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(
            ['message' => 'Synchronisation of this entity is already running. Please try again later.']
        );
    }

    /** @test */
    public function testAccessForbidden()
    {
        $roles = [
            User::ROLE_BUYER,
            User::ROLE_RECEIVER,
        ];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role_id' => $role]);
            $this->loginUser($user);
            $response = $this->send(self::METHOD_POST, $this->getUrl(), [
                'entityType' => SynchronizeLog::ENTITY_TYPE_ITEM,
            ]);
            $response->assertStatus(403);
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
