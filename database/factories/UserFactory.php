<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'name' => $this->faker->name(),
        'email' => $this->faker->unique()->safeEmail(),
        'password' => bcrypt('password'),
        'remember_token' => Str::random(10),
        'role' => 1,  // donor role
        'location_id' => 42, // Ensure this exists
        'blood_group' => $this->faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
        'weight' => $this->faker->numberBetween(45, 90),
        'gender' => $this->faker->randomElement(['Male', 'Female']),
        'last_donation_date' => $this->faker->date(),
        'contact_no' => '+92' . $this->faker->numerify('##########'),
        'address' => $this->faker->address(),
        'dob' => $this->faker->date('Y-m-d', '2005-01-01'),
    ];
}


    /**
     * Indicate that the model's email address should be unverified.
     */

}
