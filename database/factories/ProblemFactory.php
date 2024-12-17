<?php

namespace Database\Factories;

use App\Models\Problem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProblemFactory extends Factory
{
    protected $model = Problem::class;

    public function definition(): array
    {
        return [
            'number' => $this->faker->numberBetween(1, 10), // Numéro du problème
            'tries' => $this->faker->numberBetween(1, 5),   // Nombre de tentatives
            'time' => $this->faker->numberBetween(30, 300),  // Temps en minutes
            'solved' => $this->faker->boolean(),             // Résolu ou non
            'score' => $this->faker->numberBetween(50, 200), // Score du problème
        ];
    }
}
