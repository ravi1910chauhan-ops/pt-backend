<?php
namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use App\Services\Ticket\TicketService;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;

class TicketServiceTest extends TestCase
{

    public function testAll()
    {
        $this->seed();
        $service = new TicketService();
        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();

        $ticket = $service->create(
            [
                'buyerId' => UsersTableSeeder::USER_BUYER,
                'title' => null,
                'description' => null,
                'priority' => null,
                'created_by' => UsersTableSeeder::USER_MANAGER,
            ],
            $user
        );
        $this->assertNull($ticket);

        $data['fileIds'] = 1;

        $result = $service->createTicketType(
            [
                'title' => 'test',
            ]
        );
        $this->assertNotNull($result);

        $ticket = Ticket::query()->where('id', TicketTableSeeder::TICKET_1)->firstOrFail();

        $resultStatus = $service->changeStatus($ticket, Ticket::STATUS_INACTIVE);
        $this->assertNotNull($resultStatus);

        $result = $service->delete($ticket);
        $this->assertNotNull($result);

    }
}
