<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use Database\Seeders\FileTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;

class CheckTicketStatusTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $ticketId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/ticket/' . $this->ticketId;
    }

    /** @test */
    //Check status after create ticket
    public function testCheckSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->seed(FileTableSeeder::class);

        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $response = $this->send('POST', '/ticket/', [
            "buyerId" => UsersTableSeeder::USER_BUYER,
            "typeIds" => [TicketTypeTableSeeder::TYPE_1],
            "title" => 'test title',
            "description" => 'test description',
            "priority" => Ticket::PRIORITY_LOW,
            "files" => [
                FileTableSeeder::FILE_1, FileTableSeeder::FILE_2
            ]
        ]);
        $response->assertJsonFragment(['status' => 1]);
    }

    //Check status after file was deleted
    public function testCheckDeletingFile()
    {
        $this->markTestSkipped();
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(FileTableSeeder::class);

        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($buyer);

        //Create ticket
        $response = $this->send('POST', '/ticket/', [
            "buyerId" => UsersTableSeeder::USER_BUYER,
            "typeIds" => [TicketTypeTableSeeder::TYPE_1],
            "title" => 'test title',
            "description" => 'test description',
            "priority" => Ticket::PRIORITY_LOW
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->ticketId = $responseResult['result']['id'];

        //Send message as a buyer
        $this->send('POST', '/ticket/' . $this->ticketId . '/history', [
            'message' => 'test'
        ]);

        //Check status (active)
        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertJsonFragment(['status' => 1]);

        //Send message with file as an admin
        $this->loginUser($admin);
        $this->send('POST', '/ticket/' . $this->ticketId . '/history', [
            "fileIds" => [
                FileTableSeeder::FILE_1
            ]
        ]);

        //Check status (inactive)
        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertJsonFragment(['status' => 2]);

        //delete file and check status (active)
        $this->send('DELETE', '/file', ['id' => FileTableSeeder::FILE_1]);
        $response = $this->send($this->getMethod(), '/ticket/' . $this->ticketId . '/history', []);
        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertJsonFragment(['status' => 1]);
    }

    /** @test */
    //Check status after employee was changed
    public function testCheckEmployeeChanged()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $ticket = Ticket::factory([
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'status' => 2,
            'priority' => 1,
            'employee_id' => $admin->id,
            'created_at' => 1659358551
        ])->create();

        $this->ticketId = $ticket->id;

        //Change employee
        $response = $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "employeeId" => UsersTableSeeder::ADMIN2
        ]);
        $response->assertJsonFragment(['status' => 1]);
    }

    /** @test */
    //Check status after buyer was changed
    public function testCheckBuyerChanged()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $ticket = Ticket::factory([
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'status' => 2,
            'employee_id' => $admin->id,
        ])->create();
        $this->ticketId = $ticket->id;

        //Change buyer
        $response = $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "buyerId" => UsersTableSeeder::USER_BUYER_1
        ]);
        $response->assertJsonFragment(['status' => 1]);
    }
}
