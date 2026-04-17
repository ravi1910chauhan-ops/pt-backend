<?php

namespace Database\Factories\ReturnTask;

use App\Models\Auth\User;
use App\Models\ReturnTask\ReturnTask;
use Database\Seeders\ReceivingTableSeeder;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ReturnTaskFactory
 * @package Database\Factories\ReturnTaskFactory
 */
class ReturnTaskFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = ReturnTask::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'receipt_id' => ReceivingTableSeeder::ITEM_1,
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_BUYER])->id;
            },
            'status' => ReturnTask::STATUS_READY,
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
