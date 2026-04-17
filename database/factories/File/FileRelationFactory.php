<?php

namespace Database\Factories\File;

use App\Models\File\FileRelation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class FileRelationFactory
 * @package Database\Factories\File
 */
class FileRelationFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = FileRelation::class;

    public function definition(): array
    {
        return [
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
