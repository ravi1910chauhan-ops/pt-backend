<?php

namespace Database\Factories\Ticket;

use App\Models\Ticket\TicketHistory;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class TicketHistoryFactory
 * @package Database\Factories\Ticket
 */
class TicketHistoryFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = TicketHistory::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'message' => 'test message ' . random_int(1000, 10000),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
