<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DiscussionThreadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'creation_date' => $this->faker->dateTimeThisYear(),
            'id_competition' => 1,
        ];
    }
}
