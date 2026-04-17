<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Payment\Payment;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\PaymentTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ListPaymentTest extends ApiTestCase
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
        return '/payment';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(PaymentTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    public function testListSuccess()
    {
        $this->initUser();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testPagination()
    {
        $this->initUser();
        Payment::factory()->count(25)->create();

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 29,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 29,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    /** @test */
    public function testSorting()
    {
        $this->initUser();
        Payment::factory()->count(10)->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['id', '-id', 'status', '-status', 'type', '-type', 'checkNumber', '-checkNumber',
            'amount', '-amount', 'payTo', '-payTo', 'notes', '-notes', 'sent', '-sent', 'createdAt', '-createdAt'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testFilter()
    {
        $this->initUser();

        $receipt = Receipt::factory()->create();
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
            'business_name' => 'First Business',
            'wholesaler' => true
        ])->create();
        $profile2 = UserProfile::factory([
            'user_id' => $user2->id,
            'first_name' => 'Feodora',
            'last_name' => 'test2',
            'business_name' => 'Second Business',
            'wholesaler' => false
        ])->create();

        $payment1 = Payment::factory([
            'id' => 111,
            'receipt_id' => $receipt->id,
            'status' => Payment::STATUS_PROCESSING,
            'type' => Payment::TYPE_ACH,
            'user_id' => $user1->id,
            'created_at' => 1659358555,
            'sent_at' => null
        ])->create();
        $payment2 = Payment::factory([
            'id' => 222,
            'receipt_id' => null,
            'status' => Payment::STATUS_REQUESTED,
            'type' => Payment::TYPE_CHECK,
            'user_id' => $user1->id,
            'created_at' => 1659440844,
            'sent_at' => null
        ])->create();
        $payment3 = Payment::factory([
            'id' => 333,
            'receipt_id' => null,
            'status' => Payment::STATUS_SENT,
            'type' => Payment::TYPE_WIRE,
            'user_id' => $user2->id,
            'created_at' => 1659527244,
            'sent_at' => 1659358585
        ])->create();

        //filter by receipt
        $response = $this->send($this->getMethod(), $this->getUrl(), ['receipt' => false]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonFragment(['id' => $payment3->id]);
        $response->assertJsonMissing(['id' => $payment1->id]);

        //filter by status
        $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => "1,2"]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonMissing(['id' => $payment3->id]);

        //filter by type
        $response = $this->send($this->getMethod(), $this->getUrl(), ['type' => "1,4"]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonFragment(['id' => $payment3->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);

        //filter by role
        $response = $this->send($this->getMethod(), $this->getUrl(), ['role' => "wholesaler"]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonMissing(['id' => $payment3->id]);

        //filter by buyer
        $response = $this->send($this->getMethod(), $this->getUrl(), ['buyerIds' => $user2->id]);
        $response->assertJsonFragment(['id' => $payment3->id]);
        $response->assertJsonMissing(['id' => $payment1->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);

        //filter by send date
        $response = $this->send($this->getMethod(), $this->getUrl(), ['sentDate' => "1, 1659358585"]);
        $response->assertJsonFragment(['id' => $payment3->id]);
        $response->assertJsonMissing(['id' => $payment1->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);

        //filter by created date
        $response = $this->send($this->getMethod(), $this->getUrl(), ['createdDate' => "1, 1659440844"]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonMissing(['id' => $payment3->id]);
    }

    public function testSearch()
    {
        $this->initUser();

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

        $payment1 = Payment::factory(['user_id' => $user1->id])->create();
        $payment2 = Payment::factory(['user_id' => $user2->id])->create();

        //full match search by first_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->first_name]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);

        //full match search by last_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile2->last_name]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonMissing(['id' => $payment1->id]);

        //full match search by business_name
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $profile1->business_name]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);

        //full match search by user_id
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user2->uid]);
        $response->assertJsonFragment(['id' => $payment2->id]);
        $response->assertJsonMissing(['id' => $payment1->id]);

        //full match search by email
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $user1->email]);
        $response->assertJsonFragment(['id' => $payment1->id]);
        $response->assertJsonMissing(['id' => $payment2->id]);
    }

    /** @test */
    public function testBalance()
    {
        $this->markTestSkipped();
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $buyer = User::factory([
            'uid' => 123,
            'email' => 'testr@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        UserProfile::factory([
            'user_id' => $buyer->id,
        ])->create();

        //Add credits
        CreditCharge::factory([
            'buyer_id' => $buyer->id,
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 1000
        ])->create();

        //Create first requested payment
        $response = $this->send('POST', '/payment', [
            'amount' => 100,
            'echeckEmail' => 'testr@nosend.net',
            'payToFullName' => 'test user',
            'status' => Payment::STATUS_REQUESTED,
            'type' => Payment::TYPE_ECHECK,
            'userId' => $buyer->id,
            'isCreate' => true
        ]);
        $resultRequested1 = $response->getContent();
        $resultRequested1 = json_decode($resultRequested1, true);

        $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
        $response->assertJsonFragment(['historicalBalance' => 900]);

        //Create second requested payment
        $this->send('POST', '/payment', [
            'amount' => 200,
            'echeckEmail' => 'testr@nosend.net',
            'payToFullName' => 'test user',
            'status' => Payment::STATUS_REQUESTED,
            'type' => Payment::TYPE_ECHECK,
            'userId' => $buyer->id,
            'isCreate' => true
        ]);

        $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
        $response->assertJsonFragment(['historicalBalance' => 700]);

        //Change status for first payment from Requested to Void
        $this->send('PATCH', '/payment/'.$resultRequested1['result']['id'], [
            'status' => 5
        ]);

        $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
        $response->assertJsonFragment(['historicalBalance' => 1000]);
        $response->assertJsonFragment(['historicalBalance' => 800]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);//NOSONAR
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
