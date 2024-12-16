<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChallengeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Challenge::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'difficulty_level' => $this->faker->randomElement(['Facile', 'Moyenne', 'Difficile']),
            'description' => $this->faker->sentence(10),
            'statement' => $this->faker->paragraph(),
        ];
    }
}
