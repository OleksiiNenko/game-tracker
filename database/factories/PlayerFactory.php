<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => $this->faker->unique()->userName(),
            'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $this->faker->unique()->word(),
            'level' => $this->faker->numberBetween(1, 100),
            'experience' => $this->faker->numberBetween(0, 10000),
        ];
    }
}
