<?php

namespace Database\Factories\Image;

use App\Models\Image\ImageRelation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ImageRelationFactory
 */
class ImageRelationFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = ImageRelation::class;

    public function definition(): array
    {
        return [
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
