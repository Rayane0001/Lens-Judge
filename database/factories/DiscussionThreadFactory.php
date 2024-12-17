<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * The DiscussionThreadFactory class defines the default state for the DiscussionThread model.
 */
class DiscussionThreadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(), // Generate a random sentence for the title
            'creation_date' => $this->faker->dateTimeThisYear(), // Generate a random date within the current year
            'id_competition' => 1, // Set a static value for the competition ID
        ];
    }
}
