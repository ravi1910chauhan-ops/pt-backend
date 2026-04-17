<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Models\Profile\UserProfile;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UserListTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private const TEST_EMAIL = 'testLogin@nosend.net';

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
        return '/user/list';
    }

    public function testGetUserListSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('list') as $data) {
            $this->send($this->getMethod(), $this->getUrl())->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();

        $this->loginUser($user);

        for ($i = 1; $i <= 25; $i++) {
            $user = User::factory(['email' => 'test'.$i.'@nosend.net'])->create();
        }

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 35,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 35,
                'pageCount' => 4,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();

        $this->loginUser($user);

        for ($i = 1; $i <= 2; $i++) {
            $user = User::factory(['email' => 'test'.$i.'@nosend.net',
                'created_at' => time() + $i])->create();
        }

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check default sorting
        $user1 = $responseResult['result'][0];
        $user2 = $responseResult['result'][1];
        $this->assertLessThan($user1['createdAt'], $user2['createdAt']);

        //Check sorting by fields
        $fields = ['userId', '-userId', 'firstName', '-firstName', 'role', 'role', 'businessName',
            '-businessName', 'createdAt', '-createdAt'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    /** @test */
    public function testNumberOfLogin()
    {
        $user = User::factory(['email' => self::TEST_EMAIL,
            'password' => Hash::make('Password_0'),
            'email_verified_at' => time()])->create();
        UserProfile::factory([
            'user_id' => $user->id])->create();

        $code = UserToken::factory(
            [
                'user_id' => $user->id,
                'token' => random_int(100000, 999999),
                'action' => UserToken::ACTION_VERIFICATION_CODE
            ]
        )->create();

        $this->post('/user/verify-code',[
            'email' => self::TEST_EMAIL,
            'code' => $code->token
        ])->assertStatus(201);

        //Check total logins without login
        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(['totalLogins' => 0]);

        //Check total logins with login
        $this->post('/user/login',[
            'email' => self::TEST_EMAIL,
            'password' => 'Password_0'
        ])->assertStatus(201);

        $this->loginUser($user);
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(200);
        $response->assertJsonFragment(['totalLogins' => 1]);
    }

    public function testFilterByRole()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();

        $this->loginUser($user);

        //filter by role (buyer)
        $response = $this->send($this->getMethod(), $this->getUrl(), ['role' => (string)User::ROLE_BUYER]);
        $response->assertJsonFragment(['role' => User::ROLE_BUYER]);
        $response->assertJsonMissing(['role' => User::ROLE_ADMIN]);
        $response->assertJsonMissing(['role' => User::ROLE_MANAGER]);
        $response->assertJsonMissing(['role' => User::ROLE_RECEIVER]);

        //filter by role (manager)
        $response = $this->send($this->getMethod(), $this->getUrl(), ['role' => (string)User::ROLE_MANAGER]);
        $response->assertJsonFragment(['role' => User::ROLE_MANAGER]);
        $response->assertJsonMissing(['role' => User::ROLE_ADMIN]);
        $response->assertJsonMissing(['role' => User::ROLE_BUYER]);
        $response->assertJsonMissing(['role' => User::ROLE_RECEIVER]);
    }

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();

        $this->loginUser($user);

        /** @var User $user */
        $user1 = User::factory([
            'uid' => 123,
            'email' => 'firstUser@nosend.net'
        ])->create();
        $user2 = User::factory([
            'uid' => 456,
            'email' => 'seecondUser@nosend.net'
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

        //partial match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test']);
        $response->assertJsonFragment(['id' => $user1->id]);
        $response->assertJsonFragment(['id' => $user2->id]);

        //full match search by first name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $user1->id]);
        $response->assertJsonMissing(['id' => $user2->id]);

        //full match search by last name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $user2->id]);
        $response->assertJsonMissing(['id' => $user1->id]);

        //full match search by full name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name . ' ' . $profile1->last_name]);
        $response->assertJsonFragment(['id' => $user1->id]);
        $response->assertJsonMissing(['id' => $user2->id]);

        //full match search by business name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $user1->id]);
        $response->assertJsonMissing(['id' => $user2->id]);

        //full match search by uid
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '456']);
        $response->assertJsonFragment(['id' => $user2->id]);
        $response->assertJsonMissing(['id' => $user1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $user1->id]);
        $response->assertJsonMissing(['id' => $user2->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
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
