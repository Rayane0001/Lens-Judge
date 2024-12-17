<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComposeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all teams
        $teams = Team::all();
        $users = User::all();

        // Assign 3 users to each team
        $teams->each(function ($team) use ($users) {
            $users->take(3)->each(function ($user) use ($team) {
                $user->update(['id_team' => $team->id]); // Assign the user to a team
            });
        });
    }
}
