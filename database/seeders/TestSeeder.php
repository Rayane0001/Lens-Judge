<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Test;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $challenges = Challenge::all();

        $challenges->each(function ($challenge) {
            for ($i = 0; $i < 3; $i++) {
                Test::factory()->create([
                    'name' => 'Test n' . ($i + 1),
                    'input_link' => 'in_ch' . $challenge->id . '_n' . ($i + 1),
                    'output_link' => 'out_ch' . $challenge->id . '_n' . ($i + 1),
                    'id_challenge' => $challenge->id,
                ]);
            }
        });
    }
}
