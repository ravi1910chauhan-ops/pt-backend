<?php

namespace Database\Factories\Warehouse;

use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class WarehouseFactory
 * @package Database\Factories\Warehouse
 */
class WarehouseFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Warehouse::class;

    public function definition(): array
    {
        $states = ['AL', 'CT', 'DC', 'MI'];

        return [
            'warehouse_id' => $this->faker->unique()->text(10),
            'address' => $this->faker->address(),
            'address2' => $this->faker->address(),
            'apt' => $this->faker->text(10),
            'city' => $this->faker->city(),
            'state' => $states[array_rand($states)],
            'zip' => $this->faker->postcode(),
            'country' => 'US',
            'total_items' => $this->faker->numberBetween(1, 100),
            'total_cost' => $this->faker->randomFloat(2, 1),
            'status' => Warehouse::STATUS_ENABLED,
        ];
    }

    public function enabled(): Factory
    {
        return $this->state(fn(array $attributes) => ['status' => Warehouse::STATUS_ENABLED]);
    }

    public function disabled(): Factory
    {
        return $this->state(fn(array $attributes) => ['status' => Warehouse::STATUS_DISABLED]);
    }
}
