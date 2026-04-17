<?php

namespace Tests\Feature\Api\Tracking;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListTrackingTest extends ApiTestCase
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
        return '/tracking-number';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    public function testListSuccess()
    {
        $this->initUser();

        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->initUser();

        TrackingNumber::factory(['created_by_buyer' => true])->count(25)->create();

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
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        TrackingNumber::factory(['created_at' => time()-1])->create();
        TrackingNumber::factory(['created_at' => time()])->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['trackingNumber', '-trackingNumber', 'received', '-received', 'verified', '-verified', 'errors',
            '-errors', 'reward', '-reward', 'rejected', '-rejected', 'createdAt', '-createdAt'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $user1 = User::factory([
            'uid' => 123,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $user2 = User::factory([
            'uid' => 456,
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

        $trackingNumber1 = TrackingNumber::factory([
            'tracking_number' => 'tn1',
            'buyer_id' => $user1->id,
            'created_by' => $user1->id,
            'created_by_buyer' => true
            ])->create();
        $trackingNumber2 = TrackingNumber::factory([
            'tracking_number' => 'tn2',
            'created_by' => $user2->id,
            'buyer_id' => $user2->id,
            'created_by_buyer' => true
        ])->create();

        //partial match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'tn']);
        $response->assertJsonFragment(['id' => $trackingNumber1->id]);
        $response->assertJsonFragment(['id' => $trackingNumber2->id]);

        //full match search by tracking_number
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $trackingNumber2->tracking_number]);
        $response->assertJsonFragment(['id' => $trackingNumber2->id]);
        $response->assertJsonMissing(['id' => $trackingNumber1->id]);

        //full match search by first_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $trackingNumber1->id]);
        $response->assertJsonMissing(['id' => $trackingNumber2->id]);

        //full match search by last_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $trackingNumber2->id]);
        $response->assertJsonMissing(['id' => $trackingNumber1->id]);

        //full match search by business_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $trackingNumber1->id]);
        $response->assertJsonMissing(['id' => $trackingNumber2->id]);

        //full match search by user_id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user2->uid]);
        $response->assertJsonFragment(['id' => $trackingNumber2->id]);
        $response->assertJsonMissing(['id' => $trackingNumber1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $trackingNumber1->id]);
        $response->assertJsonMissing(['id' => $trackingNumber2->id]);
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
