<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket\TicketType;

class TicketTypeTableSeeder extends Seeder {

    public const TYPE_1 = 50;
    public const TYPE_2 = 51;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        TicketType::create([
            'id' => self::TYPE_1,
            'title' => 'test12345678',
            'is_used' => true,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        TicketType::create([
            'id' => self::TYPE_2,
            'title' => 'test87654321',
            'is_used' => false,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }
}
