<?php

namespace Database\Factories\TrackingNumber;

use App\Helpers\RandomHelper;
use App\Models\Auth\User;
use App\Models\TrackingNumber\TrackingNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class TrackingNumberFactory
 * @package Database\Factories\TrackingNumber
 */
class TrackingNumberFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = TrackingNumber::class;

    public function definition(): array
    {
        return [
            'tracking_number' => RandomHelper::generateTracking(35),
            'notes' => $this->faker->text(100),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_MANAGER])->id;
            },
            'buyer_id' => function () {
                return User::factory()->create(['role_id' => User::ROLE_BUYER])->id;
            },
        ];
    }

    public function createdByBuyer(): Factory
    {
        return $this->state(fn(array $attributes) => ['created_by_buyer' => 1, 'created_from_receipt' => false]);
    }
}
