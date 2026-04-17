<?php

namespace Database\Factories\Auth;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * Class UserFactory
 * @package Database\Factories\Auth
 */
class UserFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'uid' => $this->faker->unique()->numberBetween(1, 99999999),
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => $this->faker->dateTime(),
            'role_id' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
            'remember_token' => $this->faker->text(10),
            'created_by' => $this->faker->randomElement([User::CREATED_BY_USER, User::CREATED_BY_ADMIN]),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (User $user) {
            UserProfile::factory()->create(['user_id' => $user->id]);
        });
    }

    public function admin(): Factory
    {
        return $this->state(fn(array $attributes) => ['role_id' => User::ROLE_ADMIN]);
    }

    public function manager(): Factory
    {
        return $this->state(fn(array $attributes) => ['role_id' => User::ROLE_MANAGER]);
    }

    public function buyer(): Factory
    {
        return $this->state(fn(array $attributes) => ['role_id' => User::ROLE_BUYER]);
    }

    public function wholesaler(): Factory
    {
        return $this->state(fn(array $attributes) => ['role_id' => User::ROLE_BUYER])->afterCreating(
            function (User $user) {
                // delete profile created by global configure event and create new one
                UserProfile::where(['user_id' => $user->id])->delete();
                UserProfile::factory()->create(['user_id' => $user->id, 'wholesaler' => 1]);
            }
        );
    }

    public function receiver(): Factory
    {
        return $this->state(fn(array $attributes) => ['role_id' => User::ROLE_RECEIVER]);
    }
}
