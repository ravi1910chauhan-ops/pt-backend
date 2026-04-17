<?php

namespace Database\Factories\Ticket;

use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ticket\Ticket;
use Database\Seeders\TicketTypeTableSeeder;

/**
 * Class TicketTypeFactory
 * @package Database\Factories\TicketFactory
 */
class TicketTypeFactory extends Factory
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
            'title' => 'test ' . random_int(1000, 10000),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
