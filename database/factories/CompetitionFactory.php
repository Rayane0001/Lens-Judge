<?php

namespace Database\Factories;

use App\Models\Competition;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompetitionFactory extends Factory
{
    protected $model = Competition::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'registration_start_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'registration_end_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'competition_date' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'description' => $this->faker->paragraph(),
            'visual' => $this->faker->imageUrl(640, 480, 'sports'),
            'report' => $this->faker->word() . '.md',
        ];
    }
}
