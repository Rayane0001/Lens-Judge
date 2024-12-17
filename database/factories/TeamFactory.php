<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Team;
use App\Models\Competition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * The TeamFactory class defines the default state for the Team model.
 */
class TeamFactory extends Factory
{
    /**
     * The name of the model associated with this factory.
     *
     * @var string
     */
    protected $model = Team::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        // Retrieve a random competition from the database
        $competition = Competition::query()->inRandomOrder()->first();

        return [
            'name' => $this->faker->unique()->company, // Generate a unique company name
            'description' => $this->faker->paragraph, // Generate a random paragraph for the description
            'visuel' => $this->faker->imageUrl(640, 480, 'teams', true, 'Faker'), // Generate a random image URL for the visual
            'creation_date' => $this->faker->dateTimeBetween('-1 year', 'now'), // Generate a random date between last year and now
            'country_code' => $this->faker->countryCode, // Generate a random country code
            'id_coach' => 1, // Set a static value for the coach ID
            'id_competition' => $competition, // Set the competition ID to the retrieved competition
        ];
    }
}
