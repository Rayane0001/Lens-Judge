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
    // Récupère toutes les équipes
    $teams = Team::all();
    $users = User::all();

    // Assigner 3 utilisateurs à chaque équipe
    $teams->each(function ($team) use ($users) {
      $users->take(3)->each(function ($user) use ($team) {
        $user->update(['id_team' => $team->id]); // Assigner l'utilisateur à une équipe
      });
    });
  }
}
