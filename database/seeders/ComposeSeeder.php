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
        $teams = Team::all();
        $users = User::all();

        $teams->each(function ($team) use ($users) {
            foreach ($users->take(3) as $user) {
                $team->users()->attach($user->id);
            }
        });
    }
}
