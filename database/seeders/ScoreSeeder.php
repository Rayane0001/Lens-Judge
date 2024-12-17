<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Score;
use App\Models\Submission;
use App\Models\Team;
use App\Repositories\TeamRepository;
use Database\Factories\ScoreFactory;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $challenges = Challenge::all();

        $challenges->each(function ($challenge) {
            $teams = (new TeamRepository())->getTeams($challenge->id_competition);
            $teams->each(function ($team) use ($challenge) {
                $submissions = Submission::query()
                    ->where('id_team', $team->id)->where('id_challenge', $challenge->id)
                $flag = false;
                if($submissions > 0)
                foreach($submissions as $sub) {
                    if ($sub->is_correct === 1){
                        Score::factory()->count(1)->create([
                            'id_team' => $team->id,
                            'id_challenge' => $challenge->id,
                            'value' => random_int(50, 100),
                        ]);
                        $flag = true;
                        break;
                    }
                    if(!$flag) {
                        Score::factory()->count(1)->create([
                            'id_team' => $team->id,
                            'id_challenge' => $challenge->id,
                            'value' => random_int(50, 100),
                        ]);
                        $flag = true;
                        break;
                    }
                }
            });
        });
    }
}
