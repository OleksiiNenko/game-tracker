<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GameMatch>
 */
class GameMatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'server_name' => ucwords($this->faker->word) . ' Server',
            'map' => ucwords($this->faker->word),
            'status' => $this->faker->randomElement(['active', 'finished']),
            'started_at' => $this->faker->dateTimeBetween('-2 hours', 'now'),
            'ended_at' => $this->faker->optional(0.5)->dateTimeBetween('-1 hour', 'now'),
        ];
    }
}
