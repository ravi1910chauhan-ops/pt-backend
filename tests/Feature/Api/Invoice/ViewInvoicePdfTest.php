<?php

namespace Tests\Feature\Api\Invoice;

use App\Models\Auth\User;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\InvoiceTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\ItemTableSeeder;
use App\Models\Invoice\Invoice;

class ViewInvoicePdfTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $invoiceId;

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
        return '/invoice/' . $this->invoiceId . '/pdf';
    }

    /** @test */
    public function testViewSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(ReceivingTableSeeder::class);
        $this->seed(InvoiceTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->loginUser($user);
        $this->invoiceId = $invoice->id;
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
            $this->invoiceId = $data['request']['id'];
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
        $this->seed(InvoiceTableSeeder::class);
        $invoice = Invoice::query()->where('id', InvoiceTableSeeder::INVOICE_1)->firstOrFail();
        $this->invoiceId = $invoice->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->invoiceId = 1;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
