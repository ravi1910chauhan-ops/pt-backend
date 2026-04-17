<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;

class ChangeTicketStatusTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $ticketId;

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
        return '/ticket/' . $this->ticketId . '/status';
    }

    /** @test */
    public function testEditStatusSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $ticket = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->first();
        $ticket->update(['status' => Ticket::STATUS_ACTIVE]);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $this->ticketId = TicketTableSeeder::TICKET_1;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $this->ticketId = TicketTableSeeder::TICKET_1;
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
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER,
        ];
        $this->ticketId = TicketTableSeeder::TICKET_1;
        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->ticketId = TicketTableSeeder::TICKET_1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
