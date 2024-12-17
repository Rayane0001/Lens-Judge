<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Challenge;
use App\Models\Submission;

/**
 * The SubmissionSeeder class seeds the database with Submission data.
 */
class SubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create 100 submission records using the Submission factory
        Submission::factory()->count(100)->create();
    }
}
