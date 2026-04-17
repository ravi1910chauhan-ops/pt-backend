<?php

namespace Database\Factories\RmaTracking;

use App\Helpers\RandomHelper;
use App\Models\RmaTracking\RmaTrackingNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class RmaTrackingNumberFactory
 * @package Database\Factories\RmaTracking
 */
class RmaTrackingNumberFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = RmaTrackingNumber::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'tracking_number' => RandomHelper::generateTracking(35),
            'notes' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
