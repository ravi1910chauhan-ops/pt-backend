<?php

namespace Database\Factories\Payment;

use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class PaymentFactory
 * @package Database\Factories\Payment
 */
class PaymentFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'user_id' => function () {
                return User::factory()->create(['role_id' => User::ROLE_BUYER])->id;
            },
            'receipt_id' => Receipt::factory(),
            'type' => 1,
            'memo' => $this->faker->unique()->text(100),
            'notes' => $this->faker->unique()->text(100),
            'amount' => random_int(10, 1000),
        ];
    }
}
