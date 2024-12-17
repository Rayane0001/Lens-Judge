<?php

namespace Database\Seeders;

use App\Models\Competition;
use Illuminate\Database\Seeder;
use App\Models\Challenge;

/**
 * The ChallengeSeeder class seeds the database with Challenge data.
 */
class ChallengeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve all competitions from the database
        $competitions = Competition::all();

        // Create challenges and associate them with each competition
        foreach ($competitions as $competition) {
            Challenge::factory()->count(5)->create([
                'id_competition' => $competition->id, // Set the competition ID for each challenge
            ]);
        }
    }
}
