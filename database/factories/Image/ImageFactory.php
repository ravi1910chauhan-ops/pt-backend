<?php

namespace Database\Factories\Image;

use App\Models\Image\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ImageFactory
 * @package Database\Factories\Image
 */
class ImageFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Image::class;

    public function definition(): array
    {
        return [
            'url' => $this->faker->url(),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
