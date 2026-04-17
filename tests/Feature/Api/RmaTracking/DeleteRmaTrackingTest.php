<?php

namespace Tests\Feature\Api\RmaTracking;

use App\Models\Receipt\Receipt;
use App\Models\RmaTracking\RmaTrackingNumber;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class DeleteRmaTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $rmaId = 0;

    public function getMethod():string
    {
        return self::METHOD_DELETE;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/rma/' . $this->rmaId;
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $request)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $request);
    }

    /** @test */
    public function testDeleteSuccess()
    {
        $this->initUser();
        /** @var RmaTrackingNumber $savedReply */
        $rma = RmaTrackingNumber::factory()->create();
        $this->rmaId = $rma->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data['request'])->assertStatus(204);
        }
    }

    /** @test */
    public function testValidationNotFound()
    {
        $this->initUser();
        foreach ($this->getProviderData('notFound') as $data) {
            $this->historyId = $data['request']['id'];
            $response = $this->send($this->getMethod(), $this->getUrl());
            $response->assertStatus(404);
        }

    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(DatabaseSeeder::class);
        $rma = RmaTrackingNumber::factory()->create();
        $this->rmaId = $rma->id;
        $receipt = Receipt::query()->where('id', ReceivingTableSeeder::ITEM_1)->firstOrFail();
        $this->receiptId = $receipt->id;
        $roles = [
            UsersTableSeeder::USER_BUYER,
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
