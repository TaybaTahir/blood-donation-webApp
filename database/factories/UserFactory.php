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
        'gender' => $this->faker->randomElement(['Male', 'Female']),
        'contact_no' => '+92' . $this->faker->numerify('##########'),
        'address' => $this->faker->address(),
        'latitude' => 31.5427000,
        'longitude' => 74.3325000,
        'dob' => $this->faker->dateTimeBetween('-65 years', '-18 years')->format('Y-m-d'),
        'weight' => $this->faker->numberBetween(18, 65), 
        'last_donation_date' => $this->faker->dateTimeBetween('2024-01-01', 'now')->format('Y-m-d'),

    ];
}


    /**
     * Indicate that the model's email address should be unverified.
     */

}
