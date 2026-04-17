<?php

namespace Database\Factories\Ticket;

use App\Models\Ticket\TicketTypeRelation;
use Database\Seeders\TicketTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Seeders\TicketTypeTableSeeder;

/**
 * Class TicketTypeRelationFactory
 * @package Database\Factories\TicketFactory
 */
class TicketTypeRelationFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = TicketTypeRelation::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'ticket_id' => TicketTableSeeder::TICKET_1,
            'ticket_type_id' => TicketTypeTableSeeder::TYPE_1,
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
