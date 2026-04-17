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

class ListTicketHistoryTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $ticketId = 0;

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
        return '/ticket/' . $this->ticketId . '/history';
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
        $this->seed(TicketTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        TicketHistory::factory(['ticket_id' => TicketTableSeeder::TICKET_1])->count(5)->create();
        $this->ticketId = TicketTableSeeder::TICKET_1;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest()->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testPagination()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        TicketHistory::factory(['ticket_id' => TicketTableSeeder::TICKET_1])->count(25)->create();
        $this->ticketId = TicketTableSeeder::TICKET_1;

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    public function testSorting()
    {
        $this->initUser();
        $this->seed(TicketTableSeeder::class);
        $this->ticketId = TicketTableSeeder::TICKET_1;

        //messages
        $message1 = TicketHistory::factory([
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'created_at' => 1659358555
        ])->create();
        $message2 = TicketHistory::factory([
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'created_at' => 1659358557
        ])->create();

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $responseResult = $responseResult['result'];

        //Check default sorting
        $this->assertEquals($responseResult[0]['id'], $message2->id);
        $this->assertEquals($responseResult[1]['id'], $message1->id);
    }

    /** @test */
    //Check that buyer can see success history after buyer was change
    public function testListSuccessBuyer()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $buyer1 = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $buyer2 = User::query()->where('id', UsersTableSeeder::USER_BUYER_1)->firstOrFail();
        $buyer3 = User::query()->where('id', UsersTableSeeder::USER_BUYER_2)->firstOrFail();
        $this->ticketId = TicketTableSeeder::TICKET_1;

        //Send message as a buyer1
        $this->loginUser($buyer1);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'First message from buyer 1',
        ]);

        //Change buyer from buyer1 to buyer2
        $this->loginUser($admin);
        $response = $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "buyerId" => UsersTableSeeder::USER_BUYER_1
        ]);

        //Send message as a buyer2
        $this->loginUser($buyer2);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'First message from buyer 2',
        ]);

        //Create message from employee
        $this->loginUser($admin);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'First message from employee',
        ]);

        //Send message as a buyer2
        $this->loginUser($buyer2);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Second message from buyer 2',
        ]);

        //Check result for buyer 2
        $this->loginUser($buyer2);
        $response = $this->sendRequest()->assertStatus(200);
        $response->assertDontSeeText('First message from buyer 1');
        $response->assertSeeText('First message from buyer 2');
        $response->assertSeeText('First message from employee');
        $response->assertSeeText('Second message from buyer 2');

        //Change buyer from buyer2 to buyer1
        $this->loginUser($admin);
        $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "buyerId" => UsersTableSeeder::USER_BUYER
        ]);

        //Send message as an employee
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Second message from employee',
        ]);

        //Send message as a buyer1
        $this->loginUser($buyer1);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Second message from buyer 1',
        ]);

        //Check result for buyer 1
        $this->loginUser($buyer1);
        $response = $this->sendRequest()->assertStatus(200);
        $response->assertSeeText('First message from buyer 1');
        $response->assertDontSeeText('First message from buyer 2');
        $response->assertDontSeeText('First message from employee');
        $response->assertDontSeeText('Second message from buyer 2');
        $response->assertSeeText('Second message from employee');
        $response->assertSeeText('Second message from buyer 1');

        //Change buyer from buyer1 to buyer3
        $this->loginUser($admin);
        $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "buyerId" => UsersTableSeeder::USER_BUYER_2
        ]);

        //Send message as a buyer3
        $this->loginUser($buyer3);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'First message from buyer 3',
        ]);

        //Send message as an employee
        $this->loginUser($admin);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Third message from employee',
        ]);

        //Check result for buyer 3
        $this->loginUser($buyer3);
        $response = $this->sendRequest()->assertStatus(200);
        $response->assertDontSeeText('First message from buyer 1');
        $response->assertDontSeeText('First message from buyer 2');
        $response->assertDontSeeText('First message from employee');
        $response->assertDontSeeText('Second message from buyer 2');
        $response->assertDontSeeText('Second message from employee');
        $response->assertDontSeeText('Second message from buyer 1');
        $response->assertSeeText('First message from buyer 3');
        $response->assertSeeText('Third message from employee');

        //Change buyer from buyer3 to buyer2
        $this->loginUser($admin);
        $this->send('PATCH', '/ticket/' . $this->ticketId, [
            "buyerId" => UsersTableSeeder::USER_BUYER_1
        ]);

        //Send message as an employee
        $this->loginUser($admin);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Fourth message from employee',
        ]);

        //Send message as a buyer2
        $this->loginUser($buyer2);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Third message from buyer 2',
        ]);

        //Send message as an employee
        $this->loginUser($admin);
        $this->send('POST', '/ticket/' . $this->ticketId. '/history', [
            'message' => 'Last message from employee',
        ]);

        //Check result for buyer 2
        $this->loginUser($buyer2);
        $response = $this->sendRequest()->assertStatus(200);
        $response->assertDontSeeText('First message from buyer 1');
        $response->assertSeeText('First message from buyer 2');
        $response->assertSeeText('First message from employee');
        $response->assertSeeText('Second message from buyer 2');
        $response->assertDontSeeText('Second message from employee');
        $response->assertDontSeeText('Second message from buyer 1');
        $response->assertDontSeeText('First message from buyer 3');
        $response->assertDontSeeText('Third message from employee');
        $response->assertSeeText('Fourth message from employee');
        $response->assertSeeText('Third message from buyer 2');
        $response->assertSeeText('Last message from employee');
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
