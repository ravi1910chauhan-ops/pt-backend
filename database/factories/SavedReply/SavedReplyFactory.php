<?php

namespace Database\Factories\SavedReply;

use App\Models\SavedReply\SavedReply;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class SavedReplyFactory
 * @package Database\Factories\SavedReply
 */
class SavedReplyFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = SavedReply::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'name' => 'test',
            'message' => 'test message',
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
