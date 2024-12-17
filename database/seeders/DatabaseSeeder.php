<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DiscussionThread;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Supprimer toutes les anciennes données des utilisateurs
        \App\Models\User::truncate();

        // Création d'un utilisateur de test
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // Ajout d'un mot de passe sécurisé
        ]);

        // Appel des autres seeders
        $this->call([
            CompetitionSeeder::class, // Ajout du CompetitionSeeder
            LeaderboardSeeder::class, // Ajout du LeaderboardSeeder
            UserSeeder::class,
            TeamSeeder::class,
            ComposeSeeder::class,
            ChallengeSeeder::class,
            DiscussionThreadSeeder::class,
            SubmissionSeeder::class,
        ]);
    }
}
