<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CreateTicketHistoryTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public int $ticketId;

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
        return '/ticket/' . $this->ticketId . '/history';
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
    public function testCreateSuccess()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $ticket = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->firstOrFail();
        $this->loginUser($user);

        $this->ticketId = $ticket->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        $ticket = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->firstOrFail();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->ticketId = $ticket->id;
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
        $this->seed(TicketTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];
        $this->ticketId = TicketTableSeeder::TICKET_1;
        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->ticketId = TicketTableSeeder::TICKET_1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
