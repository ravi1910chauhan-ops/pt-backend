<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Auth\User;
use App\Models\File\FileRelation;
use App\Models\Ticket\Ticket;
use Database\Seeders\FileRelationTableSeeder;
use Database\Seeders\FileTableSeeder;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListTicketFilesTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/ticket/'.$this->ticketId.'/files';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest()
    {
        return $this->send($this->getMethod(), $this->getUrl());
    }

    /** @test */
    public function testListSuccess()
    {
        $this->initUser();
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->seed(FileTableSeeder::class);
        $this->seed(FileRelationTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        //Create ticket
        $response = $this->send('POST', '/ticket/', [
            "buyerId" => UsersTableSeeder::USER_BUYER,
            "typeIds" => [TicketTypeTableSeeder::TYPE_1],
            "title" => 'test title',
            "description" => 'test description',
            "priority" => Ticket::PRIORITY_LOW,
            "fileIds" => [
                FileTableSeeder::FILE_1
            ]
        ]);
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);

        $this->ticketId = $responseResult['result']['id'];

        //Send message with file
        $this->send('POST', '/ticket/' . $this->ticketId . '/history', [
            'fileIds' => [FileTableSeeder::FILE_2]
        ]);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest()->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            $response->assertJsonFragment(['id' => FileTableSeeder::FILE_1]);
            $response->assertJsonFragment(['id' => FileTableSeeder::FILE_2]);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $this->ticketId = $data['id'];
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(404);
        }
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(FileTableSeeder::class);

        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $user1 = User::factory([
            'uid' => 111,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();

        $ticket = Ticket::factory()->create();

        //files
        $file1 = FileRelation::factory([
            'model' => FileRelation::MODEL_TICKET,
            'model_id' => $ticket->id,
            'file_id' => FileTableSeeder::FILE_1,
            'created_at' => 1659358551
        ])->create();
        $file2 = FileRelation::factory([
            'model' => FileRelation::MODEL_TICKET,
            'model_id' => $ticket->id,
            'file_id' => FileTableSeeder::FILE_2,
            'created_at' => 1659358555
        ])->create();

        $this->ticketId = $ticket->id;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $responseResult = $responseResult['result'];

        //Check default sorting
        $this->assertEquals($responseResult[0]['id'], $file2->id);
        $this->assertEquals($responseResult[1]['id'], $file1->id);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $this->ticketId = TicketTableSeeder::TICKET_1;
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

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
