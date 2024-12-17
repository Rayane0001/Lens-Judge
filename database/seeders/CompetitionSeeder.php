<?php

namespace Database\Seeders;

use App\Models\Competition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * The CompetitionSeeder class seeds the database with Competition data.
 */
class CompetitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create 10 competition records using the Competition factory
        Competition::factory()->count(10)->create();
    }
}
