<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Ticket\TicketHistory;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\UserProfilesTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Database\Seeders\TicketTableSeeder;

class UpdateTicketHistoryTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $historyId = 0;

    public function getMethod():string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/ticket/history/' . $this->historyId;
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        /** @var TicketHistory $history */
        $history = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::ADMIN2]
        )->create();
        $this->historyId = $history->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data)->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        /** @var TicketHistory $history */
        $history = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::ADMIN2]
        )->create();
        $this->historyId = $history->id;
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testEditNotAllowedAnotherUser()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        /** @var TicketHistory $history */
        $history = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::USER_BUYER]
        )->create();
        $this->historyId = $history->id;
        $response = $this->send($this->getMethod(), $this->getUrl(), ['message' => 'test']);
        $response->assertStatus(403);
    }

    /** @test */
    public function testEditNotAllowedNotLastMessage()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        /** @var TicketHistory $history */
        $message1 = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::ADMIN2, 'created_at' => 1660832787]
        )->create();
        $message2 = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::ADMIN2, 'created_at' => 1660832789]
        )->create();
        $this->historyId = $message1->id;
        $response = $this->send($this->getMethod(), $this->getUrl(), ['message' => 'test']);
        $response->assertStatus(403);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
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
