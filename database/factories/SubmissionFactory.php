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
        $challenge = Test::query()->inRandomOrder()->first();

        return [
            'id_team' => $team->id,
            'id_challenge' => $challenge->id,
            'name' => 'Soumission pour ' . $challenge->name . ' de l\'équipe ' . $team->name,
            'description' => 'Description de la soumission pour ' . $challenge->name,
            'date' => now(),
            'solution' => 'Solution fictive pour le challenge ' . $challenge->name,
            'is_correct' => rand(0, 1) === 1,
        ];
    }
}
