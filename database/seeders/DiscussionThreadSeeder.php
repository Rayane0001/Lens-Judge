<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\DiscussionThread;
use Illuminate\Database\Seeder;

class DiscussionThreadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $discussions = DiscussionThread::factory()->count(10)->create();
        foreach ($discussions as $thread) {
            $thread->id_competition = Competition::query()->inRandomOrder()->first()->id;  // Définir l'ID de la compétition
            $thread->save();
        }
    }
}
