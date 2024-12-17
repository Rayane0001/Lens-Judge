<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DiscussionThread;
use App\Models\Test;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CompetitionSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(TeamSeeder::class);
        $this->call(ComposeSeeder::class);
        $this->call(ChallengeSeeder::class);
        $this->call(DiscussionThreadSeeder::class);
        $this->call(TestSeeder::class);
        $this->call(SubmissionSeeder::class);
        $this->call(MessageSeeder::class);
        $this->call(ScoreSeeder::class);
    }
}
