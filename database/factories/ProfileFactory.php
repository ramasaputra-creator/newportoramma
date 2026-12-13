<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'headline' => fake()->jobTitle(),
            'bio' => fake()->paragraph(),
            'photo_url' => null,
            'cv_url' => null,
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'location' => fake()->city(),
            'github_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,
        ];
    }
}
