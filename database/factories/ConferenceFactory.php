<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conference>
 */
class ConferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(3),
            'speakers' => fake()->name().', '.fake()->name(),
            'conference_date' => fake()->dateTimeBetween('-2 months', '+3 months')->format('Y-m-d'),
            'conference_time' => fake()->time('H:i:s'),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'capacity' => fake()->numberBetween(30, 300),
        ];
    }
}
