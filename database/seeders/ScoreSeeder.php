<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Score;
use App\Models\Team;
use Database\Factories\ScoreFactory;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = Team::all();
        $challenges = Challenge::all();

        $challenges->each(function ($challenge) use ($teams) {
            $teams->each(function ($team) use ($challenge) {
                Score::factory()->count(1)->create([
                    'id_team' => $team->id,
                    'id_challenge' => $challenge->id,]);
            });
        });
    }
}
