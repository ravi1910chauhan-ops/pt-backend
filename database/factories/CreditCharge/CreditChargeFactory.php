<?php

namespace Database\Factories\CreditCharge;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class CreditChargeFactory
 * @package Database\Factories\CreditChargeFactory
 */
class CreditChargeFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = CreditCharge::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'buyer_id' => function () {
                return User::factory()->create(['role_id' => User::ROLE_BUYER])->id;
            },
            'type' => mt_rand(CreditCharge::TYPE_CREDIT, CreditCharge::TYPE_CHARGE),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_ADMIN])->id;
            },
            'amount' => mt_rand(1, 100000),
            'notes' => 'Lorem ipsum',
        ];
    }

    public function credit(): Factory
    {
        return $this->state(fn(array $attributes) => ['type' => CreditCharge::TYPE_CREDIT]);
    }

    public function charge(): Factory
    {
        return $this->state(fn(array $attributes) => ['type' => CreditCharge::TYPE_CHARGE]);
    }
}
