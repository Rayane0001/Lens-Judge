<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Competition;

class LeaderboardSeeder extends Seeder
{
    public function run(): void
    {
        // Deleting old data
        DB::table('teams')->truncate();
        DB::table('submissions')->truncate();

        // Adding a fictional competition (if necessary)
        $competition = Competition::first() ?: Competition::create([
            'name' => 'Competition Test', // Name of the competition
            'description' => 'Fictional competition to test the site.', // Description of the competition
            'start_date' => now(),
            'end_date' => now()->addDays(7),
        ]);

        // Adding fictional teams associated with the competition
        $teams = [
            ['name' => 'GBR Treenity University of Cambridge', 'score' => 1323, 'rank' => 1],
            ['name' => 'GBR Los Patrons University of Oxford', 'score' => 1145, 'rank' => 2],
            ['name' => 'EST Double Cycle Cover University of Tartu', 'score' => 1470, 'rank' => 3],
            ['name' => 'GBR Triniceratops University of Cambridge', 'score' => 788, 'rank' => 4],
        ];

        foreach ($teams as $team) {
            // Inserting teams with the associated competition
            $teamId = DB::table('teams')->insertGetId([
                'name' => $team['name'],
                'score' => $team['score'],
                'id_competition' => $competition->id, // Associating with the competition
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Fictional submissions for each team
            for ($i = 0; $i < 10; $i++) {
                DB::table('submissions')->insert([
                    'team_id' => $teamId,
                    'problem_number' => $i + 1,
                    'tries' => rand(1, 5),
                    'time' => rand(10, 300), // time in minutes
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
