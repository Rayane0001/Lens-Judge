<?php

namespace Database\Seeders;

use App\Models\Problem;
use App\Models\Team;
use Illuminate\Database\Seeder;

class ProblemSeeder extends Seeder
{
    public function run()
    {
        // Ajouter des problèmes fictifs pour chaque équipe
        $teams = Team::all();

        foreach ($teams as $team) {
            for ($i = 1; $i <= 10; $i++) {
                Problem::create([
                    'team_id' => $team->id,
                    'number' => $i,
                    'tries' => rand(1, 5),
                    'time' => rand(10, 300), // temps en minutes
                    'solved' => rand(0, 1),  // Résolu ou non
                    'score' => rand(10, 100), // Score aléatoire
                ]);
            }
        }
    }
}
