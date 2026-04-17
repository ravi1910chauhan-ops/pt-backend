<?php

namespace Tests\Feature\Api\Tracking;

use App\Models\Auth\User;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\UserProfilesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use function Symfony\Component\Translation\t;

class CreateTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $data = [];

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
        return '/tracking-number';
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(UserProfilesTableSeeder::class);
        $this->buyer = User::query()->where('id', UsersTableSeeder::USER_BUYER)->firstOrFail();
        $this->admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->manager = User::query()->where('id', UsersTableSeeder::USER_MANAGER)->firstOrFail();
        $this->receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->firstOrFail();
    }

    private function create($dataProvider)
    {
        foreach ($this->getProviderData($dataProvider) as $this->data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $this->data['request']);
            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($this->data['responseType']));

            foreach ($this->data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testCreateSuccessAsReceiver()
    {
        $this->initUser();
        $this->loginUser($this->receiver);
        $this->create('successReceiver');
        $this->assertDatabaseHas('tracking_numbers', [
            'tracking_number' => $this->data['request']['trackingNumber'],
            'created_from_receipt' => 1
        ]);
    }

    /** @test */
    public function testCreateSuccessAsAdmin()
    {
        $this->initUser();
        $this->loginUser($this->admin);
        $this->create('successAdmin');
    }

    /** @test */
    public function testCreateSuccessAsManager()
    {
        $this->initUser();
        $this->loginUser($this->manager);
        $this->create('successManager');
        $this->assertDatabaseHas('tracking_numbers', [
            'tracking_number' => $this->data['request']['trackingNumber'],
            'created_from_receipt' => 0
        ]);
    }

    /** @test */
    public function testCreateSuccessAsBuyer()
    {
        $this->initUser();
        $this->loginUser($this->buyer);
        $this->create('successBuyer');
        $this->assertDatabaseHas('tracking_numbers', [
            'tracking_number' => $this->data['request']['trackingNumber'],
            'created_from_receipt' => 0
        ]);
    }

    /** @test */
    public function testValidationBeforeParsing()
    {
        $this->initUser();
        $this->loginUser($this->admin);

        foreach ($this->getProviderData('validationBefore') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidationAfterParsing()
    {
        $this->initUser();
        $this->loginUser($this->buyer);
        TrackingNumber::factory([
            'tracking_number' => '12345',
            'created_by' => UsersTableSeeder::USER_BUYER])->create();

        foreach ($this->getProviderData('validationAfter') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->initUser();
        //receiver can't create TN on the list
        $this->loginUser($this->receiver);
        $this->send($this->getMethod(), $this->getUrl(), [
            'trackingNumber' => '12345',
            "isReceipt" => false])->assertStatus(403);

        //buyer can't creat TN in RT/RD
        $this->loginUser($this->buyer);
        $this->send($this->getMethod(), $this->getUrl(), [
            'trackingNumber' => '12345',
            "isReceipt" => true])->assertStatus(403);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
