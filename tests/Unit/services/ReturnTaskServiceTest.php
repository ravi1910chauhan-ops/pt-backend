<?php
namespace Tests\Unit\services;

use Tests\TestCase;
use App\Services\ReturnTask\ReturnTaskService;
use Database\Seeders\UsersTableSeeder;
use App\Models\Auth\User;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;
use App\Services\Ticket\TicketHistoryService;

class ReturnTaskServiceTest extends TestCase
{

    public function testAll()
    {
        $this->seed();
        $service = new ReturnTaskService();
        $ticketHistoryService = new TicketHistoryService;
        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();
        $this->be($user);
        $returnTask = $service->create(
            [
                'receiptId' => ReceivingTableSeeder::ITEM_1,
                'trackingId' => TrackingNumberTableSeeder::TRACKING_NUMBER_1, 
            ],
            $user
        );
        $this->assertNotNull($returnTask);

        $result = $service->changeReturnTaskStatusBulk(
            [
                'ids' => [ReceivingTableSeeder::ITEM_1],
            ],
            $ticketHistoryService
        );
        $this->assertNull($result);

        $result = $service->delete($returnTask);
        $this->assertNotNull($result);
    }
}
