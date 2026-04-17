<?php

namespace Tests\Feature\Api\Payment;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Transaction\TransactionRewards;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PaymentTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;

class CreatePaymentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/payment';
    }

    private function initUser()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        TransactionRewards::create([
            'receipt_id' => ReceivingTableSeeder::ITEM_1,
            'user_id' => $user->id,
            'amount' => 100000,
        ]);
        $this->loginUser($user);
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testCreateSuccessBuyer()
    {
        $this->markTestSkipped('please review');
        $this->initUser();

        foreach ($this->getProviderData('buyerSuccessCreatePayment') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(201)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testCreateSuccessAdmin()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        TransactionRewards::create([
            'receipt_id' => ReceivingTableSeeder::ITEM_1,
            'user_id' => $user->id,
            'amount' => 100000,
        ]);
        $this->loginUser($user);

        foreach ($this->getProviderData('adminSuccessCreatePayment') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(201)
            ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidationBuyer()
    {
        $this->markTestSkipped('please review');
        $this->initUser();

        foreach ($this->getProviderData('validationBuyer') as $data) {
        $response = $this->sendRequest($data);
        $response->assertStatus(422)
            ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidationAdmin()
    {
        $this->markTestSkipped('please review');
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        TransactionRewards::create([
            'receipt_id' => ReceivingTableSeeder::ITEM_1,
            'user_id' => $user->id,
            'amount' => 100000,
        ]);
        $this->loginUser($user);

        foreach ($this->getProviderData('validationAdmin') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAmountValidation()
    {
        $this->markTestSkipped('please review');
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);
        $responseBalance = $this->send('GET', '/payment/balance');
        $responseBalanceResult = $responseBalance->getContent();
        $responseBalanceResult = json_decode($responseBalanceResult, true);
        $totalBalance =  $responseBalanceResult['result']['total'];
        $this->itemId = $payment->id;
        $response = $this->send($this->getMethod(), $this->getUrl(), [
            'type' => Payment::TYPE_ACH,
            'amount' => 2147483648,
            'achNumber' => '123',
            'routingNumber' => '123',
            'achType' => Payment::ACH_TYPE_SAVING,
            'achFullName' => 'John Doe'
        ]);
        $response->assertStatus(422);
        $response->assertJsonFragment([
            'code' => 422,
            'status' => 'error',
            'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
            'result' => [
                [
                    'code' => 1053,
                    'field' => 'amount',
                    'message' => 'Amount must be no greater than '.$totalBalance.'.'
                ]
            ],
        ]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::DEFAULT_ADMIN,
            UsersTableSeeder::USER_MANAGER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testAccessForbiddenBuyer()
    {
        $this->initUser();

        foreach ($this->getProviderData('accessForbiddenBuyer') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(403);
        }
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
