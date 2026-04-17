<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Ticket\TicketHistory;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\TicketTableSeeder;

class DeleteTicketHistoryTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $historyId = 0;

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
        return '/ticket/history/' . $this->historyId;
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testDeleteSuccess()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        /** @var TicketHistory $history */
        $history = TicketHistory::factory(
            ['ticket_id' => TicketTableSeeder::TICKET_1, 'created_by' => UsersTableSeeder::ADMIN2]
        )->create();
        $this->historyId = $history->id;
        foreach ($this->getProviderData('success') as $data) {
            $this->sendRequest($data)->assertStatus(204);
        }
    }

    /** @test */
    public function testDeleteNotAllow()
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

        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(403);

    }

    /** @test */
    public function testValidationNotFound()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->historyId = 999;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(404);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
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
