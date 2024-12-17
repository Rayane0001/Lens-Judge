<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\Competition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
  protected $model = Team::class;

  public function definition(): array
  {
    return [
        'name' => $this->faker->unique()->company,
        'description' => $this->faker->paragraph,
        'visuel' => $this->faker->imageUrl(640, 480, 'team', true, 'Faker'),
        'creation_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
        'id_coach' => 1,
        'id_competition' => Competition::factory(),
    ];
  }
}
