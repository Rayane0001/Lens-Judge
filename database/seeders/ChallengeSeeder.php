<?php

namespace Database\Seeders;

use App\Models\Competition;
use Illuminate\Database\Seeder;
use App\Models\Challenge;

class ChallengeSeeder extends Seeder
{
    public function run()
    {
        $competitions = Competition::all();

        // Crée des challenges et les associe à une compétition
        foreach ($competitions as $competition) {
            Challenge::factory()->count(5)->create([
                'id_competition' => $competition->id,
            ]);
        }
    }
}
