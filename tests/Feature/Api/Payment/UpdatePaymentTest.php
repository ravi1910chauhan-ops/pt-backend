<?php

namespace Tests\Feature\Api\Payment;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Models\Transaction\TransactionRewards;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PaymentTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class UpdatePaymentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/payment/' . $this->itemId;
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
    public function testUpdateSuccess()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);

        $this->itemId = $payment->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testNoAllowedEditSentPayment()
    {
        /**
         * Given we have a payment with a Sent status
         * For this payment all fields except status, notes, and receiptId are disabled for editing
         */
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        CreditCharge::factory()->create([
            'buyer_id' => $user->id,
            'type' => CreditCharge::TYPE_CREDIT,
            'amount' => 100
        ]);
        $receipt1 = Receipt::factory()->create(['buyer_id' => $user->id]);
        $receipt2 = Receipt::factory()->create(['buyer_id' => $user->id]);

        $payment = Payment::factory()->create(
            [
                'user_id' => $user->id,
                'status' => Payment::STATUS_SENT,
                'type' => Payment::TYPE_ECHECK,
                'amount' => 30,
                'notes' => 'hello1',
                'receipt_id' => $receipt1->id
            ]
        );
        $this->loginUser($user);

        $this->itemId = $payment->id;
        $response = $this->send($this->getMethod(), $this->getUrl(), [
            'userId' => $user->id,
            'type' => Payment::TYPE_ACH,
            'receiptId' => $receipt2->id,
            'status' => Payment::STATUS_SENT,
            'amount' => 25,
            'address' => 'test',
            'city' => 'test',
            'state' => 'AL',
            'zip' => 12345,
            'echeckEmail' => 'test@nosend.net',
            'payToFullName' => 'test',
            'memo' => 'test',
            'achNumber' => '123',
            'routingNumber' => '123456789',
            'achType' => Payment::ACH_TYPE_CHECKING,
            'achFullName' => 'test',
            'notes' => 'test test'
        ]);
        $response->assertStatus(200);
        $responseFragments = [
            ['uid' => $user->id],
            ['type' => Payment::TYPE_ECHECK], // ensure that remains the same as in the factory and was not changed
            ['amount' => 30],  // ensure that remains the same as in the factory and was not changed
            ['receiptId' => $receipt2->id],
            ['notes' => 'test test'],
        ];
        foreach ($responseFragments as $responseFragment) {
            $response->assertJsonFragment($responseFragment);
        }
    }

    /** @test */
    public function validationNotFound()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationId') as $data) {
            $this->itemId = $data['id'];
            $response = $this->sendRequest($data);

            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->markTestSkipped('please review');
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);

        $this->itemId = $payment->id;
        foreach ($this->getProviderData('validation') as $data) {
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
        $totalBalance = $responseBalanceResult['result']['total'] + $payment->amount;
        $this->itemId = $payment->id;
        $admin = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($admin);
        $response = $this->send($this->getMethod(), $this->getUrl(), [
            'userId' => UsersTableSeeder::USER_BUYER,
            'type' => Payment::TYPE_ACH,
            'receiptId' => ReceivingTableSeeder::ITEM_1,
            'status' => Payment::STATUS_REQUESTED,
            'amount' => 2147483648,
            'address' => 'test',
            'city' => 'test',
            'state' => 'AL',
            'zip' => 12345,
            'echeckEmail' => 'test@nosend.net',
            'payToFullName' => 'test',
            'memo' => 'test',
            'achNumber' => '123',
            'routingNumber' => '123',
            'achType' => Payment::ACH_TYPE_CHECKING,
            'achFullName' => 'test',
            'notes' => 'test',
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
                    'message' => 'Amount must be no greater than ' . $totalBalance . '.'
                ]
            ],
        ]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->markTestSkipped('please review');
        $this->itemId = 1;
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->itemId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
