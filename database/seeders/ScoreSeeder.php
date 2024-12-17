<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Score;
use App\Models\Submission;
use App\Models\Team;
use App\Models\Test;
use App\Repositories\TeamRepository;
use Database\Factories\ScoreFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $submissions = Submission::all();
        $processedScores = [];

        foreach ($submissions as $s) {
            $test = Test::find($s->id_test);
            if ($test && $test->challenge) {
                $idChallenge = $test->challenge->id;
                if (!in_array([$s->id_team, $idChallenge], $processedScores)) {
                    $processedScores[] = [$s->id_team, $idChallenge];

                    Score::factory()->count(1)->create([
                        'id_team' => $s->id_team,
                        'id_challenge' => $idChallenge,
                        'value' => !$s->is_correct ? 0 : random_int(50, 100),
                    ]);
                }
            }
        }
    }
}
