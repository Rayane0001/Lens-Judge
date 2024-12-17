<?php

namespace Database\Seeders;

use App\Models\DiscussionThread;
use App\Models\Message;
use App\Models\Score;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The MessageSeeder class seeds the database with Message data.
 */
class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Retrieve all users and shuffle them, then take 10 random users
        $users = User::all()->shuffle()->take(10);

        // Retrieve all discussion threads and shuffle them, then take 10 random threads
        $threads = DiscussionThread::all()->shuffle()->take(10);

        // Create messages for each user in each thread
        foreach ($users as $user) {
            foreach ($threads as $thread) {
                Message::factory()->count(1)->create([
                    'id_user' => $user->id, // Set the user ID for the message
                    'id_thread' => $thread->id, // Set the thread ID for the message
                ]);
            }
        }
    }
}
