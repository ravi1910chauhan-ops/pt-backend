<?php

namespace Database\Seeders;

use App\Models\ReturnTask\ReturnTask;
use Illuminate\Database\Seeder;

class ReturnTaskTableSeeder extends Seeder {

    public const RETURN_TASK_1 = 1;
    public const RETURN_TASK_2 = 2;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        ReturnTask::create([
            'id' => self::RETURN_TASK_1,
            'receipt_id' => ReceivingTableSeeder::ITEM_1,
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'status' => ReturnTask::STATUS_SENT,
            'notes' => 'test ' . rand(1, 100),
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        ReturnTask::create([
            'id' => self::RETURN_TASK_2,
            'receipt_id' => ReceivingTableSeeder::ITEM_2,
            'ticket_id' => TicketTableSeeder::TICKET_2,
            'warehouse_id' => WarehouseTableSeeder::WAREHOUSE_1,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'status' => ReturnTask::STATUS_HOLD,
            'notes' => 'test ' . rand(1, 100),
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }
}
