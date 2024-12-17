<?php

namespace Database\Seeders;

use App\Models\Recette;
use App\Models\Team;
use App\Models\User;
use Database\Factories\TeamFactory;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::factory()->count(50)->create();
        $teams = Team::all();
        foreach ($teams as $team) {
            $team->coach()->associate(User::query()->inRandomOrder()->first());
            $team->save();
        }
    }
}
