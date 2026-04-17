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
use App\Models\Ticket\TicketType;

class ChangeTicketTypeTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $ticketTypeId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/ticket/type/' . $this->ticketTypeId;
    }

    /** @test */
    public function testChangeTicketTypeSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $ticket = TicketType::query()->where('id', TicketTypeTableSeeder::TYPE_1)->first();
        $ticket->update(['status' => Ticket::STATUS_ACTIVE]);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        $this->ticketTypeId = TicketTypeTableSeeder::TYPE_1;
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
        $this->seed(TicketTypeTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->ticketTypeId = TicketTypeTableSeeder::TYPE_1;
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
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER,
        ];
        $this->ticketTypeId = TicketTypeTableSeeder::TYPE_1;
        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->ticketTypeId = TicketTypeTableSeeder::TYPE_1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
