<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\TicketTypeTableSeeder;
use App\Models\Ticket\Ticket;

class TicketTableSeeder extends Seeder {

    public const TICKET_1 = 1;
    public const TICKET_2 = 2;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Ticket::create([
            'id' => self::TICKET_1,
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'created_by' => UsersTableSeeder::USER_BUYER,
            'title' => 'test ' . random_int(1000, 10000),
            'description' => 'description ' . random_int(1000, 10000),
            'priority' => Ticket::PRIORITY_LOW,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        Ticket::create([
            'id' => self::TICKET_2,
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'created_by' => UsersTableSeeder::USER_BUYER,
            'title' => 'test ' . random_int(1000, 10000),
            'description' => 'description ' . random_int(1000, 10000),
            'priority' => Ticket::PRIORITY_CRITICAL,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }
}
