<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'organization' => fake()->company(),
            'type' => fake()->randomElement(['Pendidikan', 'Organisasi', 'Magang', 'Kerja']),
            'start_date' => fake()->date(),
            'end_date' => fake()->optional()->date(),
            'is_current' => false,
            'description' => fake()->paragraph(),
        ];
    }
}
