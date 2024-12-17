<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Competition;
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
        'name' => $this->faker->sentence(3), // Un nom de challenge de 3 mots
        'difficulty_level' => $this->faker->randomElement(['Facile', 'Moyenne', 'Difficile']), // Niveau de difficulté aléatoire
        'description' => $this->faker->paragraph(), // Description du challenge
        'statement' => $this->faker->paragraph(), // Énoncé du challenge
        'id_competition' => Competition::factory(), // Génère un id_competition via la factory de Competition
        'number' => $this->faker->unique()->numberBetween(1, 100), // Assurez-vous de générer une valeur pour 'number'
    ];
  }
}
