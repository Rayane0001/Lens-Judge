<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Competition;

class LeaderboardSeeder extends Seeder
{
    public function run(): void
    {
        // Suppression des anciennes données
        DB::table('teams')->truncate();
        DB::table('submissions')->truncate();

        // Ajouter une compétition fictive (si nécessaire)
        $competition = Competition::first() ?: Competition::create([
            'name' => 'Competition Test', // Nom de la compétition
            'description' => 'Compétition fictive pour tester le site.', // Description de la compétition
            'start_date' => now(),
            'end_date' => now()->addDays(7),
        ]);

        // Ajout d'équipes fictives avec association à la compétition
        $teams = [
            ['name' => 'GBR Treenity University of Cambridge', 'score' => 1323, 'rank' => 1],
            ['name' => 'GBR Los Patrons University of Oxford', 'score' => 1145, 'rank' => 2],
            ['name' => 'EST Double Cycle Cover University of Tartu', 'score' => 1470, 'rank' => 3],
            ['name' => 'GBR Triniceratops University of Cambridge', 'score' => 788, 'rank' => 4],
        ];

        foreach ($teams as $team) {
            // Insertion des équipes avec la compétition associée
            $teamId = DB::table('teams')->insertGetId([
                'name' => $team['name'],
                'score' => $team['score'],
                'competition_id' => $competition->id, // Association à la compétition
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Submissions fictives pour chaque équipe
            for ($i = 0; $i < 10; $i++) {
                DB::table('submissions')->insert([
                    'team_id' => $teamId,
                    'problem_number' => $i + 1,
                    'tries' => rand(1, 5),
                    'time' => rand(10, 300), // temps en minutes
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

