<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Transaction\TransactionRewards;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PaymentTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ChangePaymentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $paymentId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PATCH;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/payment/'.$this->paymentId;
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
    public function testChangeSuccess()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);

        $this->paymentId = $payment->id;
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
    public function testValidation()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);

        $this->paymentId = $payment->id;
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidationStatus()
    {
        $this->initUser();
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validationStatus') as $data) {
            $this->paymentId = $data['id'];
            $response = $this->sendRequest($data);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->paymentId = $payment->id;

        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->paymentId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
