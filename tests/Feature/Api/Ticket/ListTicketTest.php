<?php

namespace Tests\Feature\Api\Ticket;

use App\Models\Profile\UserProfile;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Models\Ticket\TicketTypeRelation;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Database\Seeders\UserProfilesTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Database\Seeders\TicketTypeTableSeeder;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\FileTableSeeder;
use App\Models\File\FileRelation;

class ListTicketTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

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
        return '/ticket';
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
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(TicketTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest();
            $response->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testListSuccessBuyer()
    {
        $this->seed(UsersTableSeeder::class);
        $buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->loginUser($buyer);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);

        $ticket1 = Ticket::factory([
            'id' => 111,
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'created_by' => UsersTableSeeder::ADMIN2
        ])->create();
        $ticket2 = Ticket::factory([
            'id' => 222,
            'buyer_id' => UsersTableSeeder::USER_BUYER_1,
            'created_by' => UsersTableSeeder::ADMIN2
        ])->create();
        $ticket3 = Ticket::factory([
            'id' => 333,
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'created_by' => UsersTableSeeder::USER_BUYER
        ])->create();

        $response = $this->sendRequest()->assertStatus(200);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonFragment(['id' => $ticket3->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);
    }

    /** @test */
    public function testPagination()
    {
        $this->initUser();
        $this->seed(TicketTypeTableSeeder::class);
        Ticket::factory()->count(25)->create();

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

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);

        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        $user1 = User::factory([
            'uid' => 111,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 222,
            'email' => 'seecondUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $profile1 = UserProfile::factory([
            'user_id' => $user1->id,
            'first_name' => 'test1',
            'last_name' => 'Car',
            'business_name' => 'First Business'
        ])->create();
        $profile2 = UserProfile::factory([
            'user_id' => $user2->id,
            'first_name' => 'Feodora',
            'last_name' => 'test2',
            'business_name' => 'Second Business'
        ])->create();

        $ticket1 = Ticket::factory(['id' => 999, 'buyer_id'=>$user1->id])->create();
        $ticket2 = Ticket::factory(['id' => 888, 'buyer_id'=>$user2->id])->create();

        //full match search by ticket id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '999']);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '888']);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['result.*.id' => $ticket1->id]);

        //full match search by first_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        //full match search by last_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //full match search by business_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        // full match search by user_id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user2->uid]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);
    }

    //Add filters by Last message, Files, Return Task
    public function testFilter()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(FileTableSeeder::class);

        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $manager = User::query()->where('id', UsersTableSeeder::USER_MANAGER)->firstOrFail();

        $this->loginUser($admin);

        $user1 = User::factory([
            'uid' => 111,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 222,
            'email' => 'seecondUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();

        $ticket1 = Ticket::factory([
            'buyer_id' => $user1->id,
            'status' => 1,
            'priority' => 1,
            'employee_id' => $admin->id,
            'created_at' => 1659358551
        ])->create();
        $ticket2 = Ticket::factory([
            'buyer_id'=>$user2->id,
            'status' => 2,
            'priority' => 2,
            'employee_id' => $manager->id,
            'created_at' => 1659444951
        ])->create();

        TicketTypeRelation::factory([
            'ticket_id' => $ticket1->id,
            'ticket_type_id' => TicketTypeTableSeeder::TYPE_1
        ])->create();
        TicketTypeRelation::factory([
            'ticket_id' => $ticket2->id,
            'ticket_type_id' => TicketTypeTableSeeder::TYPE_2
        ])->create();

        //files
        FileRelation::factory([
            'model' => FileRelation::MODEL_TICKET,
            'model_id' => $ticket1->id,
            'file_id' => FileTableSeeder::FILE_1
        ])->create();
        

        //filter by files (with files)
        $response = $this->send($this->getMethod(), $this->getUrl(), ['files' => true]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        //filter by files (without files)
        $response = $this->send($this->getMethod(), $this->getUrl(), ['files' => false]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //filter by type
        $response = $this->send($this->getMethod(), $this->getUrl(), ['type' => TicketTypeTableSeeder::TYPE_2]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //$ticket1->status = Ticket::STATUS_ACTIVE;
        $ticket1->update(['status' => Ticket::STATUS_ACTIVE]);
        
        //filter by status active
        $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => 1]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        //filter by priority low
        $response = $this->send($this->getMethod(), $this->getUrl(), ['priority' => 1]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);

        //filter by priority low and medium
        $response = $this->send($this->getMethod(), $this->getUrl(), ['priority' => '1,2']);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonFragment(['id' => $ticket2->id]);

        //filter by buyer
        $response = $this->send($this->getMethod(), $this->getUrl(), ['buyerIds' => $user2->id]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //filter by employee
        $response = $this->send($this->getMethod(), $this->getUrl(), ['employeeIds' => $manager->id]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //filter by one date
        $response = $this->send($this->getMethod(), $this->getUrl(), ['createdDate' => 1659444951]);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //filter by one date (interval)
        $response = $this->send($this->getMethod(), $this->getUrl(), ['createdDate' => '1659358551, 1659444951']);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonFragment(['id' => $ticket1->id]);

        //check several filters
        $response = $this->send($this->getMethod(), $this->getUrl(), ['buyerIds' => $user1->id]);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);
        
        //send message
        $this->loginUser($admin);
        $this->send('POST', '/ticket/'.$ticket1->id.'/history', ['message' => 'Test message1']);

        $this->loginUser($user1);
        $this->send('POST', '/ticket/'.$ticket1->id.'/history', ['message' => 'Test message2']);

        $this->loginUser($user2);
        $this->send('POST', '/ticket/'.$ticket2->id.'/history', ['message' => 'Test message3']);

        $this->loginUser($manager);
        $this->send('POST', '/ticket/'.$ticket2->id.'/history', ['message' => 'Test message4']);
        
        //filter by last message = employee
        $response = $this->send($this->getMethod(), $this->getUrl(), ['lastMessage' => 'employee']);
        $response->assertJsonFragment(['id' => $ticket2->id]);
        $response->assertJsonMissing(['id' => $ticket1->id]);

        //filter by last message = buyer
        $response = $this->send($this->getMethod(), $this->getUrl(), ['lastMessage' => 'buyer']);
        $response->assertJsonFragment(['id' => $ticket1->id]);
        $response->assertJsonMissing(['id' => $ticket2->id]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(TicketTypeTableSeeder::class);
        $this->seed(FileTableSeeder::class);

        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $manager = User::query()->where('id', UsersTableSeeder::USER_MANAGER)->firstOrFail();

        $this->loginUser($admin);

        $user1 = User::factory([
            'uid' => 111,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 222,
            'email' => 'seecondUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();

        $ticket1 = Ticket::factory([
            'buyer_id' => $user1->id,
            'status' => 1,
            'priority' => 1,
            'employee_id' => $admin->id,
            'created_at' => 1659358551
        ])->create();
        $ticket2 = Ticket::factory([
            'buyer_id'=>$user2->id,
            'status' => 2,
            'priority' => 2,
            'employee_id' => $manager->id,
            'created_at' => 1659444955
        ])->create();

        TicketTypeRelation::factory([
            'ticket_id' => $ticket1->id,
            'ticket_type_id' => TicketTypeTableSeeder::TYPE_1
        ])->create();
        TicketTypeRelation::factory([
            'ticket_id' => $ticket2->id,
            'ticket_type_id' => TicketTypeTableSeeder::TYPE_2
        ])->create();

        //messages
        TicketHistory::factory([
            'ticket_id' => $ticket1->id,
            'created_by' => $admin->id,
            'created_at' => 1659358555
        ])->create();
        TicketHistory::factory([
            'ticket_id' => $ticket1->id,
            'created_by' => $user1->id,
            'created_at' => 1659358557
        ])->create();
        TicketHistory::factory([
            'ticket_id' => $ticket2->id,
            'created_by' => $user2->id,
            'created_at' => 1659358556
        ])->create();
        TicketHistory::factory([
            'ticket_id' => $ticket2->id,
            'created_by' => $manager->id,
            'created_at' => 1659358558
        ])->create();

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $responseResult = $responseResult['result'];

        //Check default sorting
        $this->assertEquals($responseResult[0]['id'], $ticket2->id);
        $this->assertEquals($responseResult[1]['id'], $ticket1->id);

        //Check sorting by fields
        $fields = ['id', '-id', 'title', '-title', 'type', '-type', 'buyer', '-buyer', 'priority', '-priority', 'status', '-status',
            'lastMessage', '-lastMessage', 'modifiedAt', '-modifiedAt', 'createdAt', '-createdAt', 'employee', '-employee'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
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
