<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\Team;
use App\Models\Test;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $team = Team::query()->inRandomOrder()->first();
        $test = Test::query()->inRandomOrder()->first();

        return [
            'id_team' => $team->id,
            'id_test' => $test->id,
            'name' => 'Soumission pour ' . $test->name . ' de l\'équipe ' . $team->name,
            'description' => 'Description de la soumission pour ' . $test->name,
            'date' => now(),
            'solution' => 'Solution fictive pour le challenge ' . $test->name,
            'is_correct' => rand(0, 1) === 1,
        ];
    }
}
