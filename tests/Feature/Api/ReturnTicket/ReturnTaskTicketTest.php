<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Auth\User;
use App\Models\File\File;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Ticket\TicketType;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ReturnTaskTicketTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $returnTaskId = 0;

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
        return '/return-task/' . $this->returnTaskId . '/ticket';
    }

    /** @test */
    public function testCreateSuccessAsAdmin()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $returnTask = ReturnTask::factory()->create();
        $this->returnTaskId = $returnTask->id;

        foreach ($this->getProviderData('successAdmin') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(201);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    /**
     * Check that ticket from the return task can be created only from given types
     */
    public function testCreateAllowedTypes()
    {
        // arrange data
        $this->seed(DatabaseSeeder::class);
        $returnTask = ReturnTask::factory()->create();
        $this->returnTaskId = $returnTask->id;

        $buyer = User::factory()->buyer()->create();
        $file = File::factory()->create();
        $returnTicketTypes = TicketType::query()->whereIn('title', [
            'Item Damage',
            'Item Missing',
            'Wrong Item Received',
            'Item Not Active',
            'Buyer Request',
        ])->pluck('id')->toArray();

        $this->loginUser(User::factory()->admin()->create());
        foreach ($returnTicketTypes as $returnTicketTypeId) {
            $response = $this->send(
                $this->getMethod(),
                $this->getUrl(),
                [
                    "buyerId" => $buyer->id,
                    "typeIds" => [$returnTicketTypeId],
                    "title" => 'test title',
                    "description" => 'test description',
                    "fileIds" => [$file->id]
                ]
            );
            $response->assertStatus(201);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $returnTask = ReturnTask::factory()->create();
        $this->returnTaskId = $returnTask->id;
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
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER,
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
