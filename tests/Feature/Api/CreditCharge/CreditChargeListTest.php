<?php

namespace Tests\Feature\Api\CreditCharge;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Profile\UserProfile;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class CreditChargeListTest extends ApiTestCase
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
        return '/credits-and-charges';
    }

    public function testGetListSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
        $creditCharge = CreditCharge::factory()->create();

        foreach ($this->getProviderData('list') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        CreditCharge::factory()->count(25)->create();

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
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        /** @var User $user */
        $user1 = User::factory([
            'email' => 'user1@nosend.net',
            'role_id' => 3,
            'uid' => 123
        ])->create();
        $user2 = User::factory([
            'email' => 'user2@nosend.net',
            'role_id' => 1,
            'uid' => 678
        ])->create();
        $profile1 =  UserProfile::factory([
            'user_id' => $user1->id,
            'first_name' => 'test1',
            'business_name' => 'First Business'
        ])->create();
        $profile2 = UserProfile::factory([
            'user_id' => $user2->id,
            'last_name' => 'test2',
            'business_name' => 'Second Business'
        ])->create();

        $creditCharge1 = CreditCharge::factory(['buyer_id' => $user1->id])->create();
        $creditCharge2 = CreditCharge::factory(['buyer_id' => $user2->id])->create();

        //partial match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'user']);
        $response->assertJsonFragment(['id' => $creditCharge1->id]);
        $response->assertJsonFragment(['id' => $creditCharge2->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $creditCharge1->id]);
        $response->assertJsonMissing(['id' => $creditCharge2->id]);

        //full match search by first name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $creditCharge1->id]);
        $response->assertJsonMissing(['id' => $creditCharge2->id]);

        //full match search by last name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $creditCharge2->id]);
        $response->assertJsonMissing(['id' => $creditCharge1->id]);

        //full match search by business name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->business_name]);
        $response->assertJsonFragment(['id' => $creditCharge2->id]);
        $response->assertJsonMissing(['id' => $creditCharge1->id]);

        //full match search by uid
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->uid]);
        $response->assertJsonFragment(['id' => $creditCharge1->id]);
        $response->assertJsonMissing(['id' => $creditCharge2->id]);
    }

    public function testSorting()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        CreditCharge::factory()->count(5)->create();

        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-created_at', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'type', '-type', 'amount', '-amount', 'notes', '-notes', 'createdAt', '-createdAt'];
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
