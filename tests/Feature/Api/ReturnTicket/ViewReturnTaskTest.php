<?php

namespace Tests\Feature\Api\ReturnTicket;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\TrackingNumber\TrackingNumber;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class ViewReturnTaskTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public int $returnTaskId;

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
        return '/return-task/' . $this->returnTaskId;
    }

    /** @test */
    public function testViewSuccess()
    {
        // arrange data
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();
        //Create return task
        $receipt = Receipt::factory()->create(['buyer_id' => $buyer->id]);
        $item = Item::factory()->create();
        TrackingNumber::factory()->create(['receipt_id' => $receipt->id]);
        $returnTask = ReturnTask::factory()->create(
            [
                'receipt_id' => $receipt->id,
                'ticket_id' => null,
                'warehouse_id' => $receipt->warehouse_id,
                'created_by' => $buyer->id
            ]
        );
        ReturnTaskItem::factory()->create(['return_task_id' => $returnTask->id, 'item_id' => $item->id]);
        RmaTrackingNumber::factory()->create(['return_task_id' => $returnTask->id,]);


        /** @var ReturnTask $returnTask */
        $this->loginUser($admin);
        foreach ($this->getProviderData('success') as $data) {
            $this->returnTaskId = $returnTask->id;
            $response = $this->send($this->getMethod(), $this->getUrl(), []);

            $response->assertStatus(200)
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->returnTaskId = 0;
        $this->seed(UsersTableSeeder::class);//NOSONAR
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $this->seed(DatabaseSeeder::class);
        $this->returnTaskId = 0;
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
