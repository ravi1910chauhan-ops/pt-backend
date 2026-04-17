<?php

namespace Database\Factories\Item;

use App\Models\BoxType\BoxType;
use App\Models\Item\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ItemFactory
 * @package Database\Factories\Item
 */
class ItemFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->text(),
            'sku' => $this->faker->unique()->text(40),
            'cost' => $this->faker->randomFloat(2, 1),
            'box_type_id' => BoxType::factory(),
            'sync' => true,
        ];
    }
}
