<?php

namespace Database\Factories\Profile;

use App\Models\Profile\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class UserProfileFactory
 *
 * @package Database\Factories\Auth
 */
class UserProfileFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = UserProfile::class;

    public function definition(): array
    {
        $states = ['AL', 'CT', 'DC', 'MI'];

        return [
            'company_name' => $this->faker->text(10),
            'first_name' => $this->faker->name(),
            'last_name' => $this->faker->lastName(),
            'business_name' => $this->faker->company(),
            'address' => $this->faker->address(),
            'address2' => $this->faker->address(),
            'apt' => $this->faker->text(10),
            'city' => $this->faker->city(),
            'state' => $states[array_rand($states)],
            'zip' => $this->faker->postcode(),
            'country' => 'US',
            'cell_phone' => $this->faker->e164PhoneNumber(),
            'work_phone' => $this->faker->e164PhoneNumber(),
            'referral_source' => $this->faker->text(50),
            'reason_for_join' => 1,
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
        ];
    }
}
