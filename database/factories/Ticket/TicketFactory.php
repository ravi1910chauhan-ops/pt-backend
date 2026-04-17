<?php

namespace Database\Factories\Ticket;

use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ticket\Ticket;
use Database\Seeders\TicketTypeTableSeeder;

/**
 * Class TicketFactory
 * @package Database\Factories\TicketFactory
 */
class TicketFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Ticket::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'buyer_id' => UsersTableSeeder::USER_BUYER,
            'title' => 'test ' . random_int(1000, 10000),
            'description' => 'test description ' . random_int(1000, 10000),
            'priority' => Ticket::PRIORITY_LOW,
            'created_by' => UsersTableSeeder::USER_BUYER,
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
