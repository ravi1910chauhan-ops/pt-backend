<?php

namespace Database\Factories\File;

use App\Models\File\File;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class FileFactory
 * @package Database\Factories\File
 */
class FileFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = File::class;

    public function definition(): array
    {
        return [
            'url' => $this->faker->url(),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
