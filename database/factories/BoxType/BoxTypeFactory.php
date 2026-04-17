<?php

namespace Database\Factories\BoxType;

use App\Models\BoxType\BoxType;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoxTypeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BoxType::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word(),
            'length' => $this->faker->randomFloat(2, 1, 400),
            'width' => $this->faker->randomFloat(2, 1, 400),
            'height' => $this->faker->randomFloat(2, 1, 400),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
