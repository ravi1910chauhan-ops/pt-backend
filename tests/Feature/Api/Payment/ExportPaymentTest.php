<?php

namespace Tests\Feature\Api\Payment;

use App\Models\Auth\User;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\PaymentTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\ItemTableSeeder;
use App\Models\Payment\Payment;

class ExportPaymentTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $paymentId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/payment/'.$this->paymentId . '/export';
    }

    /** @test */
    public function testExportSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(PaymentTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->loginUser($user);
        $this->paymentId = $payment->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $this->paymentId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(PaymentTableSeeder::class);
        $payment = Payment::query()->where('id', PaymentTableSeeder::PAYMENT_1)->firstOrFail();
        $this->paymentId = $payment->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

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
