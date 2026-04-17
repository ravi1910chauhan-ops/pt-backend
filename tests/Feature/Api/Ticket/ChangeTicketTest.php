<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Auth\User;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use App\Models\Ticket\Ticket;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;

class ChangeTicketTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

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
        return '/ticket/'.$this->ticketId;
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
    public function testChangeSuccess()
    {
        $this->initUser();
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $model = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->firstOrFail();
        $this->loginUser($user);

        $this->ticketId = $model->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);

            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $model = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->firstOrFail();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $this->ticketId = $model->id;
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
        $this->ticketId = 1;
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->ticketId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
